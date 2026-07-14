<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProbationEvaluation extends Model
{
    protected $fillable = [
        'employee_id', 'milestone', 'due_date', 'status', 'score',
        'submitted_by', 'submitted_at',
    ];

    protected $casts = [
        'due_date' => 'date',
        'submitted_at' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
