<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Baris agregat untuk Monitoring Center & Dashboard "Today's Action Center".
 * Diisi/diperbarui oleh App\Services\MonitoringRecalculationService (lihat
 * scheduled command monitoring:recalculate), bukan ditulis langsung dari UI.
 */
class MonitoringItem extends Model
{
    protected $fillable = [
        'source_type', 'source_id', 'title', 'owner_user_id', 'department_id',
        'due_date', 'severity', 'recalculated_at',
    ];

    protected $casts = [
        'due_date' => 'date',
        'recalculated_at' => 'datetime',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function scopeSeverity($query, string $severity)
    {
        return $query->where('severity', $severity);
    }

    public function scopeForType($query, string $type)
    {
        return $query->where('source_type', $type);
    }
}
