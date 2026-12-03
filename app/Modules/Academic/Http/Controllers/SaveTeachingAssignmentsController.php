<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\SaveTeachingAssignmentsAction;
use App\Modules\Academic\Http\Requests\SaveTeachingAssignmentsRequest;
use App\Modules\Academic\Models\Classroom;
use Illuminate\Http\RedirectResponse;

class SaveTeachingAssignmentsController
{
    public function __invoke(
        SaveTeachingAssignmentsRequest $request,
        SaveTeachingAssignmentsAction $action,
    ): RedirectResponse {
        $classroom = Classroom::query()->findOrFail((int) $request->validated('classroom_id'));

        /** @var array<int|string, int|string|null> $teachers */
        $teachers = $request->validated('teachers') ?? [];
        $action->execute($classroom, $teachers);

        return redirect()
            ->route('academic.assignments', ['kelas' => $classroom->id])
            ->with('status', 'Pengampu mata pelajaran untuk kelas '.$classroom->name.' berhasil disimpan.');
    }
}
