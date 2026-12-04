<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\SaveSubjectGroupAction;
use App\Modules\Academic\Http\Requests\SaveSubjectGroupRequest;
use App\Modules\Academic\Models\Curriculum;
use App\Modules\Academic\Models\SubjectGroup;
use Illuminate\Http\RedirectResponse;

class UpdateSubjectGroupController
{
    public function __invoke(
        SaveSubjectGroupRequest $request,
        SubjectGroup $subjectGroup,
        SaveSubjectGroupAction $action,
    ): RedirectResponse {
        $validated = $request->validated();
        $defaultId = Curriculum::ensureDefaultExists()->id;
        $curriculumId = (int) ($validated['curriculum_id'] ?? $subjectGroup->curriculum_id ?? $defaultId);

        $action->execute([
            'curriculum_id' => $curriculumId,
            'name' => (string) $validated['name'],
            'sort_order' => (int) $validated['sort_order'],
        ], $subjectGroup);

        $params = ['tab' => 'kelompok'];
        if ($curriculumId !== $defaultId) {
            $params['kurikulum'] = $curriculumId;
        }

        return redirect()
            ->route('academic.subjects', $params)
            ->with('status', 'Kelompok mapel berhasil diperbarui.');
    }
}
