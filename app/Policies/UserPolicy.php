<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function update(User $user, User $target): bool
    {
        return $user->id === $target->id;
    }

    public function viewAdmin(User $user): bool
    {
        return (bool) ($user->is_admin ?? false);
    }
}
