<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Interview extends Model
{
    protected $fillable = [
        'candidate_id', 'type', 'scheduled_at', 'interviewer_id', 'status',
        'score', 'result', 'feedback', 'feedback_submitted_at',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'feedback_submitted_at' => 'datetime',
    ];

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }

    public function interviewer()
    {
        return $this->belongsTo(User::class, 'interviewer_id');
    }

    public function needsFeedback(): bool
    {
        return $this->status === 'done' && is_null($this->feedback_submitted_at);
    }
}
