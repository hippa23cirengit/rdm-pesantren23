<?php

namespace App\Modules\Students\Http\Controllers;

use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Students\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;

class EditStudentController
{
    public function __invoke(Student $student): View
    {
        Gate::authorize('update', $student);

        $activePeriod = AcademicPeriod::active();
        $classrooms = $activePeriod !== null
            ? Classroom::query()
                ->where('academic_period_id', $activePeriod->id)
                ->orderBy('grade_level')
                ->orderBy('name')
                ->get()
            : collect();

        $activeEnrollment = $activePeriod !== null
            ? $student->enrollments()
                ->where('academic_period_id', $activePeriod->id)
                ->where('is_active', true)
                ->first()
            : null;

        return view('students.edit', [
            'student' => $student,
            'classrooms' => $classrooms,
            'currentClassroomId' => $activeEnrollment?->classroom_id,
        ]);
    }
}
