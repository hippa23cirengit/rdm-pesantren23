<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Modules\AccessControl\Queries\SidebarNavigationQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowDashboardController
{
    public function __invoke(Request $request, SidebarNavigationQuery $sidebarQuery): View
    {
        $user = $request->user()->load('roles');

        return view('access-control.dashboard', [
            'user' => $user,
            'roles' => $user->roles,
            'teacherData' => $sidebarQuery->forTeacherSidebar(),
        ]);
    }
}
