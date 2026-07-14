<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'department_id', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    // Roles recognized by RBAC middleware. Keep in sync with docs/PRD.md §3.
    public const ROLES = [
        'super_admin', 'talent_acquisition', 'hr_manager',
        'department_manager', 'supervisor', 'director',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    // JWTSubject contract
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return ['role' => $this->role];
    }
}
