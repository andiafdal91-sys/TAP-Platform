<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    protected $fillable = [
        'vacancy_id', 'name', 'email', 'phone', 'source', 'status', 'current_stage_since',
    ];

    protected $casts = [
        'current_stage_since' => 'datetime',
    ];

    public function vacancy()
    {
        return $this->belongsTo(Vacancy::class);
    }

    public function interviews()
    {
        return $this->hasMany(Interview::class);
    }

    public function statusHistory()
    {
        return $this->hasMany(CandidateStatusHistory::class);
    }

    /**
     * Pindah status kandidat + catat history. Dipanggil oleh Kanban board.
     * Ini adalah titik pemicu workflow Modul 9 (Automation): saat status
     * menjadi 'join', service Employee::createFromCandidate() dipanggil.
     */
    public function moveTo(string $newStatus, ?int $changedBy, ?string $note = null): void
    {
        $this->statusHistory()->create([
            'from_status' => $this->status,
            'to_status' => $newStatus,
            'changed_by' => $changedBy,
            'note' => $note,
            'changed_at' => now(),
        ]);

        $this->update([
            'status' => $newStatus,
            'current_stage_since' => now(),
        ]);
    }
}
