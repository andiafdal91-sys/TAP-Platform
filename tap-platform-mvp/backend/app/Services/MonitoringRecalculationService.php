<?php

namespace App\Services;

use App\Models\Interview;
use App\Models\Employee;
use App\Models\KpiEntry;
use App\Models\MonitoringItem;
use App\Models\ProbationEvaluation;
use App\Models\Vacancy;
use Carbon\Carbon;

/**
 * Satu-satunya tempat yang menulis ke tabel `monitoring_items`.
 *
 * Dipanggil oleh scheduled command `monitoring:recalculate` (setiap 15 menit,
 * lihat routes/console.php) dan juga oleh observer saat sebuah record sumber
 * berubah (mis. interview selesai dijadwalkan ulang). Dashboard & Monitoring
 * Center Controller HANYA membaca dari monitoring_items — tidak pernah query
 * langsung ke tabel sumber — supaya response tetap cepat (<300ms) walau data
 * besar.
 *
 * "Due soon" didefinisikan H-3 sebelum due_date, sesuai PRD.
 */
class MonitoringRecalculationService
{
    private const DUE_SOON_DAYS = 3;

    public function recalculateAll(): int
    {
        $count = 0;
        $count += $this->recalculateVacancySla();
        $count += $this->recalculateInterviewsDue();
        $count += $this->recalculateProbationDue();
        $count += $this->recalculateKpiDue();
        $count += $this->recalculateContractDue();

        return $count;
    }

    private function upsert(string $type, int $sourceId, array $attrs): void
    {
        MonitoringItem::updateOrCreate(
            ['source_type' => $type, 'source_id' => $sourceId],
            $attrs + ['recalculated_at' => now()]
        );
    }

    private function severityFor(?Carbon $dueDate): string
    {
        if (! $dueDate) {
            return 'complete';
        }
        if ($dueDate->isPast()) {
            return 'overdue';
        }
        if ($dueDate->diffInDays(now()) <= self::DUE_SOON_DAYS) {
            return 'due_soon';
        }

        return 'complete'; // masih jauh dari due date -> tidak perlu tampil merah/kuning
    }

    private function recalculateVacancySla(): int
    {
        $n = 0;
        Vacancy::whereNotIn('status', ['closed', 'draft'])->each(function (Vacancy $v) use (&$n) {
            $dueDate = $v->opened_at
                ? Carbon::parse($v->opened_at)->addDays($v->sla_days)
                : null;

            $this->upsert('vacancy_sla', $v->id, [
                'title' => "Vacancy \"{$v->title}\" — SLA {$v->sla_days} hari",
                'owner_user_id' => $v->requester_id,
                'department_id' => $v->department_id,
                'due_date' => $dueDate,
                'severity' => $this->severityFor($dueDate),
            ]);
            $n++;
        });

        return $n;
    }

    private function recalculateInterviewsDue(): int
    {
        $n = 0;
        Interview::where('status', 'scheduled')
            ->orWhere(function ($q) {
                $q->where('status', 'done')->whereNull('feedback_submitted_at');
            })
            ->with('candidate')
            ->each(function (Interview $i) use (&$n) {
                $isFeedbackGap = $i->needsFeedback();
                $dueDate = $isFeedbackGap
                    ? Carbon::parse($i->scheduled_at)->addDay() // feedback diharapkan H+1
                    : Carbon::parse($i->scheduled_at);

                $label = $isFeedbackGap
                    ? "Feedback interview belum diisi — {$i->candidate?->name}"
                    : "Interview terjadwal — {$i->candidate?->name}";

                $this->upsert('interview_due', $i->id, [
                    'title' => $label,
                    'owner_user_id' => $i->interviewer_id,
                    'due_date' => $dueDate,
                    'severity' => $this->severityFor($dueDate),
                ]);
                $n++;
            });

        return $n;
    }

    private function recalculateProbationDue(): int
    {
        $n = 0;
        ProbationEvaluation::where('status', '!=', 'submitted')
            ->with('employee.candidate')
            ->each(function (ProbationEvaluation $e) use (&$n) {
                $dueDate = Carbon::parse($e->due_date);
                $name = $e->employee?->candidate?->name ?? "Employee #{$e->employee_id}";

                $this->upsert('probation_due', $e->id, [
                    'title' => "Evaluasi probation {$e->milestone} hari — {$name}",
                    'owner_user_id' => $e->employee?->supervisor_id,
                    'department_id' => $e->employee?->department_id,
                    'due_date' => $dueDate,
                    'severity' => $this->severityFor($dueDate),
                ]);
                $n++;
            });

        return $n;
    }

    private function recalculateKpiDue(): int
    {
        $n = 0;
        $currentPeriod = now()->format('Y-m');
        // KPI due tanggal 5 tiap bulan berjalan (asumsi kebijakan HR)
        $dueDate = Carbon::createFromFormat('Y-m-d', $currentPeriod.'-05');

        KpiEntry::where('period', $currentPeriod)
            ->whereNotIn('status', ['approved'])
            ->with('department')
            ->each(function (KpiEntry $k) use (&$n, $dueDate) {
                $this->upsert('kpi_due', $k->id, [
                    'title' => "KPI {$k->department?->name} — periode {$k->period}",
                    'owner_user_id' => $k->department?->manager_user_id,
                    'department_id' => $k->department_id,
                    'due_date' => $dueDate,
                    'severity' => $this->severityFor($dueDate),
                ]);
                $n++;
            });

        return $n;
    }

    private function recalculateContractDue(): int
    {
        $n = 0;
        Employee::whereNotNull('contract_end_date')
            ->where('contract_type', 'pkwt')
            ->each(function (Employee $e) use (&$n) {
                $dueDate = Carbon::parse($e->contract_end_date);
                $name = $e->candidate?->name ?? "Employee #{$e->id}";

                $this->upsert('contract_due', $e->id, [
                    'title' => "Kontrak PKWT segera habis — {$name}",
                    'owner_user_id' => $e->supervisor_id,
                    'department_id' => $e->department_id,
                    'due_date' => $dueDate,
                    'severity' => $this->severityFor($dueDate),
                ]);
                $n++;
            });

        return $n;
    }
}
