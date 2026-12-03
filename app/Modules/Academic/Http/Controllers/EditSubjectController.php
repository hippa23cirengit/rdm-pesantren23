<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Models\Subject;
use App\Modules\Academic\Models\SubjectGroup;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;

class EditSubjectController
{
    public function __invoke(Subject $subject): View
    {
        Gate::authorize('academic.subjects.manage');

        return view('academic.subjects-edit', [
            'subject' => $subject,
            'subjectGroups' => SubjectGroup::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }
}
