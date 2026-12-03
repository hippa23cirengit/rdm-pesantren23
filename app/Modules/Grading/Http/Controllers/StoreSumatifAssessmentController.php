<?php

namespace App\Modules\Grading\Http\Controllers;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Actions\StoreSumatifAssessmentAction;
use App\Modules\Grading\Http\Requests\StoreSumatifAssessmentRequest;
use Illuminate\Http\RedirectResponse;

class StoreSumatifAssessmentController
{
    public function __invoke(
        StoreSumatifAssessmentRequest $request,
        TeachingAssignment $assignment,
        StoreSumatifAssessmentAction $action,
    ): RedirectResponse {
        $validated = $request->validated();

        $assessment = $action->execute(
            $assignment,
            (string) $validated['title'],
            isset($validated['default_score']) && $validated['default_score'] !== ''
                ? (int) $validated['default_score']
                : null,
        );

        $assignment->load(['subject:id,code,name', 'classroom:id,name']);

        return redirect()
            ->route('grading.sumatif', [
                'mapel' => $assignment->subject?->code,
                'kelas' => $assignment->classroom?->name,
            ])
            ->with('status', 'Kolom penilaian "'.$assessment->title.'" berhasil ditambahkan.');
    }
}
