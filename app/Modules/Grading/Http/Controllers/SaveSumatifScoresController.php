<?php

namespace App\Modules\Grading\Http\Controllers;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Actions\SaveSumatifScoresAction;
use App\Modules\Grading\Http\Requests\SaveSumatifScoresRequest;
use Illuminate\Http\RedirectResponse;

class SaveSumatifScoresController
{
    public function __invoke(
        SaveSumatifScoresRequest $request,
        TeachingAssignment $assignment,
        SaveSumatifScoresAction $action,
    ): RedirectResponse {
        /** @var array<int|string, array<int|string, int|string|null>> $scores */
        $scores = $request->validated('scores') ?? [];

        $action->execute($assignment, $scores);
        $assignment->load(['subject:id,code,name', 'classroom:id,name']);

        return redirect()
            ->route('grading.sumatif', [
                'mapel' => $assignment->subject?->code,
                'kelas' => $assignment->classroom?->name,
            ])
            ->with('status', 'Nilai sumatif berhasil disimpan dan rerata RPH diperbarui.');
    }
}
