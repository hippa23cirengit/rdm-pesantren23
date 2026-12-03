<?php

namespace App\Modules\Students\Http\Controllers;

use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Students\Queries\StudentsQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowStudentsController
{
    public function __invoke(Request $request, StudentsQuery $query): View
    {
        $rawClassroom = $request->query('rombel');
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

        $search = trim((string) $request->query('q', ''));

        return view('students.index', $query->get($classroomId, $search));
    }
}
