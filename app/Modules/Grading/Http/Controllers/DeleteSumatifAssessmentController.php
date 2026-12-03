<?php

namespace App\Modules\Grading\Http\Controllers;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Actions\DeleteSumatifAssessmentAction;
use App\Modules\Grading\Models\SumatifAssessment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class DeleteSumatifAssessmentController
{
    public function __invoke(
        TeachingAssignment $assignment,
        SumatifAssessment $assessment,
        DeleteSumatifAssessmentAction $action,
    ): RedirectResponse {
        Gate::authorize('update', $assignment);

        $title = $assessment->title;
        $action->execute($assignment, $assessment);
        $assignment->load(['subject:id,code,name', 'classroom:id,name']);

        return redirect()
            ->route('grading.sumatif', [
                'mapel' => $assignment->subject?->code,
                'kelas' => $assignment->classroom?->name,
            ])
            ->with('status', 'Kolom penilaian "'.$title.'" berhasil dihapus.');
    }
}
