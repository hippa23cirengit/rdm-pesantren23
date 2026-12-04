<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\DeleteSubjectAction;
use App\Modules\Academic\Models\Curriculum;
use App\Modules\Academic\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class DeleteSubjectController
{
    public function __invoke(Subject $subject, DeleteSubjectAction $action): RedirectResponse
    {
        Gate::authorize('academic.subjects.manage');

        $name = $subject->name;
        $curriculumId = (int) $subject->curriculum_id;
        $defaultId = Curriculum::defaultCurriculum()?->id;

        $action->execute($subject);

        $params = [];
        if ($curriculumId > 0 && $curriculumId !== $defaultId) {
            $params['kurikulum'] = $curriculumId;
        }

        return redirect()
            ->route('academic.subjects', $params)
            ->with('status', 'Mata pelajaran "'.$name.'" berhasil dihapus.');
    }
}
