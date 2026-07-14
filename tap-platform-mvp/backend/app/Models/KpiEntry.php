<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KpiEntry extends Model
{
    protected $fillable = [
        'department_id', 'period', 'submitted_by', 'status', 'reviewed_by', 'reviewed_at',
    ];

    protected $casts = ['reviewed_at' => 'datetime'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
