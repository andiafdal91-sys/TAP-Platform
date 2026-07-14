<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'candidate_id', 'user_id', 'join_date', 'department_id',
        'supervisor_id', 'contract_type', 'contract_end_date',
    ];

    protected $casts = [
        'join_date' => 'date',
        'contract_end_date' => 'date',
    ];

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function probationEvaluations()
    {
        return $this->hasMany(ProbationEvaluation::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    /**
     * Modul 5: dipanggil otomatis saat kandidat pindah status ke 'join'.
     * Membuat jadwal evaluasi 30/60/90 hari sekaligus.
     */
    public static function createFromCandidate(Candidate $candidate, array $attrs): self
    {
        $employee = self::create([
            'candidate_id' => $candidate->id,
            'join_date' => $attrs['join_date'] ?? now()->toDateString(),
            'department_id' => $attrs['department_id'],
            'supervisor_id' => $attrs['supervisor_id'] ?? null,
            'contract_type' => $attrs['contract_type'] ?? 'pkwt',
            'contract_end_date' => $attrs['contract_end_date'] ?? null,
        ]);

        $joinDate = \Carbon\Carbon::parse($employee->join_date);
        foreach ([30, 60, 90] as $milestone) {
            $employee->probationEvaluations()->create([
                'milestone' => $milestone,
                'due_date' => $joinDate->copy()->addDays($milestone),
                'status' => 'pending',
            ]);
        }

        return $employee;
    }
}
