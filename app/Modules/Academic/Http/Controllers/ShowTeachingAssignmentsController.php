<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Queries\AcademicQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowTeachingAssignmentsController
{
    public function __invoke(Request $request, AcademicQuery $query): View
    {
        $rawClassroom = $request->query('kelas');
        $classroomId = null;

        if (is_numeric($rawClassroom)) {
            $classroomId = (int) $rawClassroom;
        } elseif (is_string($rawClassroom) && $rawClassroom !== '') {
            $activePeriod = AcademicPeriod::active();
            $classroomId = Classroom::query()
                ->when($activePeriod !== null, static fn ($q) => $q->where('academic_period_id', $activePeriod->id))
                ->where('name', $rawClassroom)
                ->value('id');
        }

        return view('academic.assignments', $query->get($classroomId));
    }
}
