<?php

namespace App\Modules\Students\Http\Controllers;

use App\Modules\Academic\Models\Classroom;
use App\Modules\Students\Actions\PromoteStudentsAction;
use App\Modules\Students\Http\Requests\PromoteStudentsRequest;
use Illuminate\Http\RedirectResponse;

class PromoteStudentsController
{
    public function __invoke(PromoteStudentsRequest $request, PromoteStudentsAction $action): RedirectResponse
    {
        $validated = $request->validated();
        $sourceClassroom = Classroom::query()->findOrFail((int) $validated['source_classroom_id']);

        /** @var list<int> $studentIds */
        $studentIds = array_map('intval', $validated['student_ids']);
        $targetDestination = (string) $validated['target_destination'];

        $processed = $action->execute($sourceClassroom, $studentIds, $targetDestination);

        return redirect()
            ->route('students.promotions', ['asal' => $sourceClassroom->id])
            ->with('status', $processed.' santri berhasil diproses untuk kenaikan/kelulusan.');
    }
}
