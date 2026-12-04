<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Modules\AccessControl\Actions\ResolveWorkspaceModeAction;
use App\Modules\AccessControl\Queries\AdminDashboardQuery;
use App\Modules\AccessControl\Queries\SidebarNavigationQuery;
use App\Modules\AccessControl\Queries\TeacherDashboardQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowDashboardController
{
    public function __invoke(
        Request $request,
        ResolveWorkspaceModeAction $modeResolver,
        AdminDashboardQuery $adminQuery,
        SidebarNavigationQuery $sidebarQuery,
        TeacherDashboardQuery $teacherQuery,
    ): View {
        $user = $request->user()->load('roles');
        $preferredMode = $request->session()->get('workspace_mode');
        $workspaceContext = $modeResolver->execute(
            $user,
            is_string($preferredMode) ? $preferredMode : null,
        );

        $search = $request->query('q');

        return view('access-control.dashboard', [
            'user' => $user,
            'roles' => $user->roles,
            'workspaceContext' => $workspaceContext,
            'adminData' => $workspaceContext['mode'] === 'admin'
                ? $adminQuery->get(is_string($search) ? $search : null)
                : null,
            'teacherData' => $workspaceContext['mode'] !== 'admin'
                ? $teacherQuery->get($user)
                : $sidebarQuery->forTeacherSidebar($user),
        ]);
    }
}
