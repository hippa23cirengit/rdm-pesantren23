<?php

namespace App\Modules\Grading\Http\Controllers;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Actions\SaveTermExamScoresAction;
use App\Modules\Grading\Http\Requests\SaveTermExamScoresRequest;
use Illuminate\Http\RedirectResponse;

class SaveTermExamScoresController
{
    public function __invoke(
        SaveTermExamScoresRequest $request,
        TeachingAssignment $assignment,
        SaveTermExamScoresAction $action,
    ): RedirectResponse {
        $validated = $request->validated();

        $applyBulk = $request->input('action') === 'bulk'
            && isset($validated['bulk_pas'])
            && $validated['bulk_pas'] !== '';

        /** @var array<int|string, int|string|null> $ptsScores */
        $ptsScores = $validated['pts'] ?? [];
        /** @var array<int|string, int|string|null> $pasScores */
        $pasScores = $validated['pas'] ?? [];

        $action->execute(
            $assignment,
            $ptsScores,
            $pasScores,
            $applyBulk ? (int) $validated['bulk_pas'] : null,
        );

        $assignment->load(['subject:id,code,name', 'classroom:id,name']);

        return redirect()
            ->route('grading.sas', [
                'mapel' => $assignment->subject?->code,
                'kelas' => $assignment->classroom?->name,
            ])
            ->with('status', $applyBulk
                ? 'Nilai massal PAS/SAS berhasil diterapkan ke seluruh santri.'
                : 'Nilai ujian semester berhasil disimpan.');
    }
}
