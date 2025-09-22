<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Motor;

class MotorPolicy
{
    /**
     * Tentukan apakah user bisa update motor ini.
     */
    public function update(User $user, Motor $motor): bool
    {
        return $user->id === $motor->owner_id;
    }

    /**
     * Tentukan apakah user bisa delete motor ini.
     */
    public function delete(User $user, Motor $motor): bool
    {
        return $user->id === $motor->owner_id;
    }
}