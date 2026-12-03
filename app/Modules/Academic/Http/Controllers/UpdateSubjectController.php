<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\SaveSubjectAction;
use App\Modules\Academic\Http\Requests\SaveSubjectRequest;
use App\Modules\Academic\Models\Subject;
use Illuminate\Http\RedirectResponse;

class UpdateSubjectController
{
    public function __invoke(
        SaveSubjectRequest $request,
        Subject $subject,
        SaveSubjectAction $action,
    ): RedirectResponse {
        $validated = $request->validated();

        $action->execute([
            'subject_group_id' => (int) $validated['subject_group_id'],
            'code' => (string) $validated['code'],
            'name' => (string) $validated['name'],
            'grade_level' => (string) $validated['grade_level'],
            'kkm' => (int) $validated['kkm'],
        ], $subject);

        return redirect()
            ->route('academic.subjects')
            ->with('status', 'Mata pelajaran "'.$subject->name.'" berhasil diperbarui.');
    }
}
