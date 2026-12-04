<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Models\SubjectGroup;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;

class EditSubjectGroupController
{
    public function __invoke(SubjectGroup $subjectGroup): View
    {
        Gate::authorize('academic.subjects.manage');

        return view('academic.subject-groups-edit', [
            'group' => $subjectGroup->loadMissing('curriculum'),
        ]);
    }
}
