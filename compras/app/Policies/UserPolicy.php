<?php

namespace App\Policies;

use App\Models\User;
use App\Support\Permissions\UserPermissions;

class UserPolicy
{
    public function manage(User $user): bool
    {
        return $user->can(UserPermissions::MANAGE);
    }

    public function viewAny(User $user): bool
    {
        return $user->can(UserPermissions::MANAGE);
    }

    public function create(User $user): bool
    {
        return $user->can(UserPermissions::MANAGE);
    }

    public function update(User $user, User $model): bool
    {
        return $user->can(UserPermissions::MANAGE);
    }

    public function delete(User $user, User $model): bool
    {
        return $user->can(UserPermissions::MANAGE) && $user->id !== $model->id;
    }
}
