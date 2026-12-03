<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Models\User;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Homeroom\Models\Extracurricular;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowUserDetailController
{
    public function __invoke(Request $request, User $user): View
    {
        abort_unless($request->user()->can('view', $user), 403);

        $user->load('roles.permissions:id,slug,name,module');
        $activePeriod = AcademicPeriod::active();

        $teachingAssignments = $activePeriod !== null
            ? TeachingAssignment::query()
                ->where('academic_period_id', $activePeriod->id)
                ->where('teacher_id', $user->id)
                ->with(['subject:id,code,name', 'classroom:id,name'])
                ->get()
            : collect();

        $homeroomClassrooms = $activePeriod !== null
            ? Classroom::query()
                ->where('academic_period_id', $activePeriod->id)
                ->where('homeroom_teacher_id', $user->id)
                ->get(['id', 'name'])
            : collect();

        $coordinatedExtracurriculars = Extracurricular::query()
            ->where('coordinator_id', $user->id)
            ->orderBy('name')
            ->get(['id', 'name', 'schedule']);

        return view('access-control.users-show', [
            'targetUser' => $user,
            'permissionSlugs' => $user->permissionSlugs(),
            'activePeriod' => $activePeriod,
            'teachingAssignments' => $teachingAssignments,
            'homeroomClassrooms' => $homeroomClassrooms,
            'coordinatedExtracurriculars' => $coordinatedExtracurriculars,
        ]);
    }
}
