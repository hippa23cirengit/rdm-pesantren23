<?php

namespace App\Modules\AccessControl\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->hasPermission('access_control.users.manage');
    }

    public function view(User $actor, User $target): bool
    {
        return $actor->hasPermission('access_control.users.manage');
    }

    public function create(User $actor): bool
    {
        return $actor->hasPermission('access_control.users.manage');
    }

    public function update(User $actor, User $target): bool
    {
        return $actor->hasPermission('access_control.users.manage');
    }
}
