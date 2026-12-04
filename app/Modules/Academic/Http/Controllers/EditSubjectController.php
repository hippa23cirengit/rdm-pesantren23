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

        $curriculumId = (int) $subject->curriculum_id;

        return view('academic.subjects-edit', [
            'subject' => $subject->loadMissing(['curriculum', 'gradeLevels']),
            'subjectGroups' => SubjectGroup::query()
                ->when($curriculumId > 0, fn ($q) => $q->where('curriculum_id', $curriculumId))
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }
}
