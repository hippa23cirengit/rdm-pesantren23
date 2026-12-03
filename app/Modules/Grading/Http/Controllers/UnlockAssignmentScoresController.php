<?php

namespace App\Modules\Grading\Http\Controllers;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Actions\UnlockAssignmentScoresAction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class UnlockAssignmentScoresController
{
    public function __invoke(
        TeachingAssignment $assignment,
        UnlockAssignmentScoresAction $action,
    ): RedirectResponse {
        Gate::authorize('unlock', $assignment);

        $action->execute($assignment);
        $assignment->loadMissing(['subject:id,name']);

        return redirect()
            ->route('grading.status', ['kelas' => $assignment->classroom_id])
            ->with('status', 'Kunci nilai '.$assignment->subject?->name.' berhasil dibuka kembali.');
    }
}
