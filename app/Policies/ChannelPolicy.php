<?php

namespace App\Policies;

use App\Models\Channel;
use App\Models\User;

class ChannelPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->isAdmin($user);
    }

    public function view(User $user, Channel $channel): bool
    {
        return $this->isAdmin($user);
    }

    public function create(User $user): bool
    {
        return $this->isAdmin($user);
    }

    public function update(User $user, Channel $channel): bool
    {
        return $this->isAdmin($user);
    }

    public function delete(User $user, Channel $channel): bool
    {
        return $this->isAdmin($user);
    }

    public function restore(User $user, Channel $channel): bool
    {
        return $this->isAdmin($user);
    }

    public function forceDelete(User $user, Channel $channel): bool
    {
        return $this->isAdmin($user);
    }

    private function isAdmin(User $user): bool
    {
        return $user->hasRole('admin') || $user->can('manage channels');
    }
}
