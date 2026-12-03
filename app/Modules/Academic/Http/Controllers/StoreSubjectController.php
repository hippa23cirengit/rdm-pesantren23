<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\SaveSubjectAction;
use App\Modules\Academic\Http\Requests\SaveSubjectRequest;
use Illuminate\Http\RedirectResponse;

class StoreSubjectController
{
    public function __invoke(SaveSubjectRequest $request, SaveSubjectAction $action): RedirectResponse
    {
        $validated = $request->validated();

        $subject = $action->execute([
            'subject_group_id' => (int) $validated['subject_group_id'],
            'code' => (string) $validated['code'],
            'name' => (string) $validated['name'],
            'grade_level' => (string) $validated['grade_level'],
            'kkm' => (int) $validated['kkm'],
        ]);

        return redirect()
            ->route('academic.subjects')
            ->with('status', 'Mata pelajaran "'.$subject->name.'" berhasil ditambahkan.');
    }
}
