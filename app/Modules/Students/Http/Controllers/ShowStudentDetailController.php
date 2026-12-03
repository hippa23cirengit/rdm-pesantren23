<?php

namespace App\Modules\Students\Http\Controllers;

use App\Modules\Students\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;

class ShowStudentDetailController
{
    public function __invoke(Student $student): View
    {
        Gate::authorize('view', $student);

        $student->load([
            'enrollments.classroom.period',
            'mutations',
        ]);

        return view('students.show', [
            'student' => $student,
        ]);
    }
}
