<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Models\User;
use App\Modules\AccessControl\Actions\SaveAdministrativeRolesAction;
use App\Modules\AccessControl\Models\Role;
use App\Modules\AccessControl\Queries\UserListQuery;
use Illuminate\Contracts\View\View;

class ShowRolesController
{
    public function __invoke(UserListQuery $query): View
    {
        $adminRoles = Role::query()
            ->whereIn('slug', SaveAdministrativeRolesAction::ADMIN_ROLE_SLUGS)
            ->orderBy('id')
            ->get(['id', 'slug', 'name']);

        $users = User::query()
            ->where('is_active', true)
            ->with('roles:id,slug,name')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'nuptk']);

        return view('access-control.roles', [
            'roles' => $query->roles(),
            'adminRoles' => $adminRoles,
            'users' => $users,
        ]);
    }
}
