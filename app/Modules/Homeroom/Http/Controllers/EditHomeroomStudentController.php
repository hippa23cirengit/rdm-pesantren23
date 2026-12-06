<?php

namespace App\Modules\Homeroom\Http\Controllers;

use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Students\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class EditHomeroomStudentController
{
    public function __invoke(Request $request, Student $student): View
    {
        Gate::authorize('homeroom.progress.view');

        $activePeriod = AcademicPeriod::active();
        $enrollment = $activePeriod !== null
            ? $student->enrollments()->where('academic_period_id', $activePeriod->id)->where('is_active', true)->first()
            : null;

        $classroom = $enrollment !== null ? Classroom::query()->find($enrollment->classroom_id) : null;
        if ($classroom === null) {
            abort(403, 'Santri tidak terdaftar pada rombel aktif yang Anda ampu.');
        }

        Gate::authorize('manage', $classroom);

        return view('homeroom.students-edit', [
            'student' => $student,
            'classroom' => $classroom,
        ]);
    }
}
