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

        /** @var array<int|string, int|string|null> $scores */
        $scores = is_array($validated['scores'] ?? null) ? $validated['scores'] : [];

        $assessment = $action->execute(
            assignment: $assignment,
            title: isset($validated['title']) ? (string) $validated['title'] : null,
            defaultScore: isset($validated['default_score']) && $validated['default_score'] !== ''
                ? (int) $validated['default_score']
                : null,
            tpNumber: isset($validated['tp_number']) && $validated['tp_number'] !== ''
                ? (int) $validated['tp_number']
                : null,
            materialSummary: isset($validated['material_summary']) ? (string) $validated['material_summary'] : null,
            thresholdScore: isset($validated['threshold_score']) && $validated['threshold_score'] !== ''
                ? (int) $validated['threshold_score']
                : null,
            scoresByStudent: $scores,
        );

        $assignment->load(['subject:id,code,name', 'classroom:id,name']);

        return redirect()
            ->route('grading.sumatif', [
                'mapel' => $assignment->subject?->code,
                'kelas' => $assignment->classroom?->name,
            ])
            ->with('status', 'Penilaian "'.$assessment->title.'" berhasil ditambahkan.');
    }
}
