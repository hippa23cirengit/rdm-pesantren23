<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\SaveSubjectGroupAction;
use App\Modules\Academic\Http\Requests\SaveSubjectGroupRequest;
use App\Modules\Academic\Models\Curriculum;
use Illuminate\Http\RedirectResponse;

class StoreSubjectGroupController
{
    public function __invoke(SaveSubjectGroupRequest $request, SaveSubjectGroupAction $action): RedirectResponse
    {
        $validated = $request->validated();
        $defaultId = Curriculum::ensureDefaultExists()->id;
        $curriculumId = (int) ($validated['curriculum_id'] ?? $defaultId);

        $group = $action->execute([
            'curriculum_id' => $curriculumId,
            'name' => (string) $validated['name'],
            'sort_order' => (int) $validated['sort_order'],
        ]);

        $params = ['tab' => 'kelompok'];
        if ($curriculumId !== $defaultId) {
            $params['kurikulum'] = $curriculumId;
        }

        return redirect()
            ->route('academic.subjects', $params)
            ->with('status', 'Kelompok mapel "'.$group->name.'" berhasil ditambahkan.');
    }
}
