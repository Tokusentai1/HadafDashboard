<?php

namespace App\Policies;

use App\Models\User;

class SupervisorPolicy
{
    public function viewAny(User $user): bool
    {
        return !empty(array_intersect(['admin'], $user->roles));
    }

    public function view(User $user): bool
    {
        return !empty(array_intersect(['admin'], $user->roles));
    }

    public function create(User $user): bool
    {
        return !empty(array_intersect(['admin'], $user->roles));
    }

    public function update(User $user): bool
    {
        return !empty(array_intersect(['admin'], $user->roles));
    }

    public function delete(User $user): bool
    {
        return !empty(array_intersect(['admin'], $user->roles));
    }
}
