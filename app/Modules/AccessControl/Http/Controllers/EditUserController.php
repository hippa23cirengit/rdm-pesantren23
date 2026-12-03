<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Models\User;
use App\Modules\AccessControl\Queries\UserListQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class EditUserController
{
    public function __invoke(Request $request, User $user, UserListQuery $query): View
    {
        abort_unless($request->user()->can('update', $user), 403);

        $user->load('roles:id');

        return view('access-control.users-edit', [
            'targetUser' => $user,
            'roles' => $query->roles(),
            'assignedRoleIds' => $user->roles->pluck('id')->all(),
        ]);
    }
}
