<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Models\User;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\Curriculum;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;

class EditClassroomController
{
    public function __invoke(Classroom $classroom): View
    {
        Gate::authorize('academic.subjects.manage');

        $classroom->loadMissing(['curriculum', 'homeroomTeacher', 'period'])
            ->loadCount(['teachingAssignments', 'enrollments']);

        return view('academic.classrooms-edit', [
            'classroom' => $classroom,
            'curriculums' => Curriculum::query()->orderByDesc('is_default')->orderBy('id')->get(),
            'teachers' => User::query()->assignableAsTeacher()->orderBy('name')->get(['id', 'name', 'nuptk']),
        ]);
    }
}
