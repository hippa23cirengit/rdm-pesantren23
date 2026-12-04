<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\DeleteSubjectGroupAction;
use App\Modules\Academic\Models\Curriculum;
use App\Modules\Academic\Models\SubjectGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class DeleteSubjectGroupController
{
    public function __invoke(SubjectGroup $subjectGroup, DeleteSubjectGroupAction $action): RedirectResponse
    {
        Gate::authorize('academic.subjects.manage');

        $name = $subjectGroup->name;
        $curriculumId = (int) $subjectGroup->curriculum_id;
        $defaultId = Curriculum::defaultCurriculum()?->id;

        $action->execute($subjectGroup);

        $params = ['tab' => 'kelompok'];
        if ($curriculumId > 0 && $curriculumId !== $defaultId) {
            $params['kurikulum'] = $curriculumId;
        }

        return redirect()
            ->route('academic.subjects', $params)
            ->with('status', 'Kelompok mapel "'.$name.'" berhasil dihapus.');
    }
}
