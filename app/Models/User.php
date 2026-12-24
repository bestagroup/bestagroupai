<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    public const ROLES = ['owner'=>'مدیر کل', 'manager'=>'مدیر پروژه', 'sales'=>'کارشناس فروش و ارتباط با مشتری', 'editor'=>'مدیر محتوا'];
    public const CRM_ROLES = ['owner','manager','sales'];

    protected $fillable = ['name', 'email', 'password', 'role', 'active'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'active' => 'boolean'];
    }

    public function supervises(): bool
    {
        return $this->active && $this->role === 'owner';
    }

    public function seesSales(): bool
    {
        return $this->active && in_array($this->role,['owner','sales'],true);
    }

    public function seesProjects(): bool
    {
        return $this->active && in_array($this->role,['owner','manager'],true);
    }

    public function usesCrm(): bool
    {
        return $this->active && in_array($this->role, self::CRM_ROLES, true);
    }
}
