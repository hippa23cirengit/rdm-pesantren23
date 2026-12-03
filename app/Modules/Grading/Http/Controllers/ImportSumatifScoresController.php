<?php

namespace App\Modules\Grading\Http\Controllers;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Actions\ImportSumatifScoresAction;
use App\Modules\Grading\Http\Requests\ImportSumatifScoresRequest;
use Illuminate\Http\RedirectResponse;

class ImportSumatifScoresController
{
    public function __invoke(
        ImportSumatifScoresRequest $request,
        TeachingAssignment $assignment,
        ImportSumatifScoresAction $action,
    ): RedirectResponse {
        $file = $request->file('excel_file');
        $count = $action->execute($assignment, $file->getRealPath(), $file->getClientOriginalExtension());
        $assignment->load(['subject:id,code', 'classroom:id,name']);

        return redirect()
            ->route('grading.sumatif', [
                'mapel' => $assignment->subject?->code,
                'kelas' => $assignment->classroom?->name,
            ])
            ->with('status', "Impor Excel sumatif selesai untuk {$count} santri dan rerata RPH diperbarui.");
    }
}
