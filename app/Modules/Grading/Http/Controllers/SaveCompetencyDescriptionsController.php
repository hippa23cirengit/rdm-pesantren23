<?php

namespace App\Modules\Grading\Http\Controllers;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Actions\SaveCompetencyDescriptionsAction;
use App\Modules\Grading\Http\Requests\SaveCompetencyDescriptionsRequest;
use Illuminate\Http\RedirectResponse;

class SaveCompetencyDescriptionsController
{
    public function __invoke(
        SaveCompetencyDescriptionsRequest $request,
        TeachingAssignment $assignment,
        SaveCompetencyDescriptionsAction $action,
    ): RedirectResponse {
        $validated = $request->validated();
        $resetAll = ($validated['action'] ?? 'save') === 'reset_all';

        /** @var array<int|string, string|null> $descriptions */
        $descriptions = $validated['descriptions'] ?? [];

        $action->execute($assignment, $descriptions, $resetAll);

        $assignment->load(['subject:id,code,name', 'classroom:id,name']);

        return redirect()
            ->route('grading.index', [
                'mapel' => $assignment->subject?->code,
                'kelas' => $assignment->classroom?->name,
            ])
            ->with('status', $resetAll
                ? 'Seluruh Capaian Kompetensi berhasil dikembalikan ke susunan otomatis.'
                : 'Capaian Kompetensi santri berhasil disimpan.');
    }
}
