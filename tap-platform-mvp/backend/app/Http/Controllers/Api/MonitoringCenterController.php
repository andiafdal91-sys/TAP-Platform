<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MonitoringItem;
use Illuminate\Http\Request;

/**
 * Modul 7 — Monitoring Center.
 * Selalu membaca dari tabel monitoring_items (sudah dihitung oleh
 * MonitoringRecalculationService), tidak pernah join langsung ke tabel
 * sumber, agar tetap ringan walau datanya besar.
 */
class MonitoringCenterController extends Controller
{
    private const CATEGORY_LABELS = [
        'vacancy_sla' => 'Vacancy Over SLA',
        'interview_due' => 'Interview Due',
        'probation_due' => 'Probation Due',
        'kpi_due' => 'KPI Due',
        'contract_due' => 'Contract Due',
        'pending_approval' => 'Pending Approval',
        'outstanding_task' => 'Outstanding Task',
    ];

    public function index(Request $request)
    {
        $user = $request->user();

        $query = MonitoringItem::query()->with(['owner:id,name', 'department:id,name']);

        // Director & Super Admin lihat semua; role lain hanya item miliknya
        // atau departemennya, kecuali eksplisit filter ?scope=all diminta
        // (dan role mengizinkan).
        if (! $user->hasAnyRole(['super_admin', 'director', 'hr_manager'])) {
            $query->where(function ($q) use ($user) {
                $q->where('owner_user_id', $user->id)
                    ->orWhere('department_id', $user->department_id);
            });
        }

        if ($type = $request->query('type')) {
            $query->forType($type);
        }

        if ($severity = $request->query('severity')) {
            $query->severity($severity);
        }

        $items = $query->orderByRaw("CASE severity WHEN 'overdue' THEN 0 WHEN 'due_soon' THEN 1 ELSE 2 END")
            ->orderBy('due_date')
            ->paginate($request->integer('per_page', 25));

        return response()->json($items);
    }

    /** Ringkasan jumlah per kategori x severity — dipakai kartu Monitoring Center & Dashboard. */
    public function summary(Request $request)
    {
        $user = $request->user();

        $query = MonitoringItem::query();
        if (! $user->hasAnyRole(['super_admin', 'director', 'hr_manager'])) {
            $query->where(function ($q) use ($user) {
                $q->where('owner_user_id', $user->id)
                    ->orWhere('department_id', $user->department_id);
            });
        }

        $rows = $query->selectRaw('source_type, severity, count(*) as total')
            ->groupBy('source_type', 'severity')
            ->get();

        $summary = [];
        foreach (self::CATEGORY_LABELS as $type => $label) {
            $summary[$type] = [
                'label' => $label,
                'overdue' => 0,
                'due_soon' => 0,
                'complete' => 0,
            ];
        }
        foreach ($rows as $row) {
            if (isset($summary[$row->source_type])) {
                $summary[$row->source_type][$row->severity] = (int) $row->total;
            }
        }

        return response()->json(array_values($summary));
    }
}
