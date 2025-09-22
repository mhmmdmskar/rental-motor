<?php

namespace App\Traits;

trait HasRoles
{
    public function hasRole($role)
    {
        return $this->role === $role;
    }
    
    public function roles()
    {
        return [$this->role];
    }
    
    public function hasAnyRole($roles)
    {
        return in_array($this->role, (array) $roles);
    }
    
    public function hasAllRoles($roles)
    {
        return in_array($this->role, (array) $roles);
    }
}