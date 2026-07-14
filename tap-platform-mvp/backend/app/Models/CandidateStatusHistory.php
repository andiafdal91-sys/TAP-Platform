<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CandidateStatusHistory extends Model
{
    public $timestamps = false;

    protected $fillable = ['candidate_id', 'from_status', 'to_status', 'changed_by', 'note', 'changed_at'];

    protected $casts = ['changed_at' => 'datetime'];

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }
}
