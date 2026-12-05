<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Models\User;
use App\Modules\AccessControl\Queries\UserListQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowUsersController
{
    public function __invoke(Request $request, UserListQuery $query): View
    {
        $search = $request->query('q');
        $keyword = is_string($search) ? trim($search) : '';

        return view('access-control.users', [
            'users' => $query->users($keyword),
            'roles' => $query->roles(),
            'search' => $keyword,
            'defaultPassword' => User::resolvedDefaultPassword(),
        ]);
    }
}
