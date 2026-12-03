<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\SaveSubjectGroupAction;
use App\Modules\Academic\Http\Requests\SaveSubjectGroupRequest;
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

        $action->execute([
            'name' => (string) $validated['name'],
            'sort_order' => (int) $validated['sort_order'],
        ], $subjectGroup);

        return redirect()
            ->route('academic.subjects', ['tab' => 'kelompok'])
            ->with('status', 'Kelompok mapel berhasil diperbarui.');
    }
}
