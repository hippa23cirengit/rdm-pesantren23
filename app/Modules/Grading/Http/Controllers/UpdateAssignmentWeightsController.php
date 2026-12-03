<?php

namespace App\Modules\Grading\Http\Controllers;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Actions\UpdateAssignmentWeightsAction;
use App\Modules\Grading\Http\Requests\UpdateAssignmentWeightsRequest;
use Illuminate\Http\RedirectResponse;

class UpdateAssignmentWeightsController
{
    public function __invoke(
        UpdateAssignmentWeightsRequest $request,
        TeachingAssignment $assignment,
        UpdateAssignmentWeightsAction $action,
    ): RedirectResponse {
        $validated = $request->validated();

        $action->execute($assignment, [
            'weekly_hours' => (int) $validated['weekly_hours'],
            'weight_nh' => (int) $validated['weight_nh'],
            'weight_pts' => (int) $validated['weight_pts'],
            'weight_pas' => (int) $validated['weight_pas'],
        ]);

        $assignment->load(['subject:id,code,name', 'classroom:id,name']);

        return redirect()
            ->route('grading.weights', [
                'mapel' => $assignment->subject?->code,
                'kelas' => $assignment->classroom?->name,
            ])
            ->with('status', 'Bobot penilaian berhasil disimpan dan nilai akhir diperbarui.');
    }
}
