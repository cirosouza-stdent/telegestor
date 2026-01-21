<?php

namespace App\Policies;

use App\Models\Plan;
use App\Models\User;

class PlanPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->isAdmin($user);
    }

    public function view(User $user, Plan $plan): bool
    {
        return $this->isAdmin($user);
    }

    public function create(User $user): bool
    {
        return $this->isAdmin($user);
    }

    public function update(User $user, Plan $plan): bool
    {
        return $this->isAdmin($user);
    }

    public function delete(User $user, Plan $plan): bool
    {
        return $this->isAdmin($user);
    }

    public function restore(User $user, Plan $plan): bool
    {
        return $this->isAdmin($user);
    }

    public function forceDelete(User $user, Plan $plan): bool
    {
        return $this->isAdmin($user);
    }

    private function isAdmin(User $user): bool
    {
        return $user->hasRole('admin') || $user->can('manage plans');
    }
}
