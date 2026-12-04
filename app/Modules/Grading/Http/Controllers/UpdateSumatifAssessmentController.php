<?php

namespace App\Modules\Grading\Http\Controllers;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Actions\UpdateSumatifAssessmentAction;
use App\Modules\Grading\Http\Requests\UpdateSumatifAssessmentRequest;
use App\Modules\Grading\Models\SumatifAssessment;
use Illuminate\Http\RedirectResponse;

class UpdateSumatifAssessmentController
{
    public function __invoke(
        UpdateSumatifAssessmentRequest $request,
        TeachingAssignment $assignment,
        SumatifAssessment $assessment,
        UpdateSumatifAssessmentAction $action,
    ): RedirectResponse {
        $validated = $request->validated();

        /** @var array<int|string, int|string|null> $scores */
        $scores = is_array($validated['scores'] ?? null) ? $validated['scores'] : [];

        $updated = $action->execute(
            assignment: $assignment,
            assessment: $assessment,
            title: isset($validated['title']) ? (string) $validated['title'] : null,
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
            ->with('status', 'Penilaian "'.$updated->title.'" berhasil diperbarui.');
    }
}
