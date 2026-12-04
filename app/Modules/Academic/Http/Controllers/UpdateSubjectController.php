<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\SaveSubjectAction;
use App\Modules\Academic\Http\Requests\SaveSubjectRequest;
use App\Modules\Academic\Models\Curriculum;
use App\Modules\Academic\Models\Subject;
use App\Modules\Academic\Models\SubjectGroup;
use Illuminate\Http\RedirectResponse;

class UpdateSubjectController
{
    public function __invoke(
        SaveSubjectRequest $request,
        Subject $subject,
        SaveSubjectAction $action,
    ): RedirectResponse {
        $validated = $request->validated();
        $defaultId = Curriculum::ensureDefaultExists()->id;
        $curriculumId = (int) ($validated['curriculum_id']
            ?? SubjectGroup::query()->whereKey((int) $validated['subject_group_id'])->value('curriculum_id')
            ?? $subject->curriculum_id
            ?? $defaultId);

        $action->execute([
            'curriculum_id' => $curriculumId,
            'subject_group_id' => (int) $validated['subject_group_id'],
            'code' => (string) $validated['code'],
            'name' => (string) $validated['name'],
            'grade_level' => (string) $validated['grade_level'],
            'kkm' => (int) $validated['kkm'],
        ], $subject);

        $params = $curriculumId !== $defaultId ? ['kurikulum' => $curriculumId] : [];

        return redirect()
            ->route('academic.subjects', $params)
            ->with('status', 'Mata pelajaran "'.$subject->name.'" berhasil diperbarui.');
    }
}
