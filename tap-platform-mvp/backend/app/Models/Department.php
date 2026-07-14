<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['name', 'manager_user_id'];

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_user_id');
    }

    public function kpiEntries()
    {
        return $this->hasMany(KpiEntry::class);
    }
}
