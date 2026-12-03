<?php

namespace App\Modules\Grading\Http\Controllers;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Actions\SubmitAssignmentScoresAction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class SubmitAssignmentScoresController
{
    public function __invoke(
        TeachingAssignment $assignment,
        SubmitAssignmentScoresAction $action,
    ): RedirectResponse {
        Gate::authorize('update', $assignment);

        $action->execute($assignment);
        $assignment->load(['subject:id,code,name', 'classroom:id,name']);

        return redirect()
            ->route('grading.index', [
                'mapel' => $assignment->subject?->code,
                'kelas' => $assignment->classroom?->name,
            ])
            ->with('status', 'Nilai '.$assignment->subject?->name.' ('.$assignment->classroom?->name.') berhasil dikirim dan dikunci.');
    }
}
