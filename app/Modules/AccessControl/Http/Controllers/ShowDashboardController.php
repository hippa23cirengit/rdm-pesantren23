<?php

namespace App\Modules\AccessControl\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowDashboardController
{
    public function __invoke(Request $request): View
    {
        $user = $request->user()->load('roles');

        return view('access-control.dashboard', [
            'user' => $user,
            'roles' => $user->roles,
        ]);
    }
}
