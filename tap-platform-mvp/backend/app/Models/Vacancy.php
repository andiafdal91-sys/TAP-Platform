<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    protected $fillable = [
        'title', 'department_id', 'requester_id', 'approved_by', 'status',
        'hiring_target', 'hiring_priority', 'sla_days', 'opened_at', 'closed_at',
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function candidates()
    {
        return $this->hasMany(Candidate::class);
    }

    /** Hari sejak dibuka; dipakai job monitoring untuk deteksi SLA breach. */
    public function daysOpen(): int
    {
        if (! $this->opened_at) {
            return 0;
        }

        return (int) $this->opened_at->diffInDays(now());
    }

    public function isOverSla(): bool
    {
        return $this->status !== 'closed' && $this->daysOpen() > $this->sla_days;
    }
}
