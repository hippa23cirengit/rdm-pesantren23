<?php

namespace App\Modules\Grading\Http\Controllers;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Actions\ImportTermExamScoresAction;
use App\Modules\Grading\Http\Requests\ImportTermExamScoresRequest;
use Illuminate\Http\RedirectResponse;

class ImportTermExamScoresController
{
    public function __invoke(
        ImportTermExamScoresRequest $request,
        TeachingAssignment $assignment,
        ImportTermExamScoresAction $action,
    ): RedirectResponse {
        $file = $request->file('excel_file');
        $count = $action->execute($assignment, $file->getPathname(), $file->getClientOriginalExtension());
        $assignment->load(['subject:id,code', 'classroom:id,name']);

        return redirect()
            ->route('grading.sas', [
                'mapel' => $assignment->subject?->code,
                'kelas' => $assignment->classroom?->name,
            ])
            ->with('status', "Impor nilai PTS/PAS selesai untuk {$count} santri dan nilai akhir diperbarui.");
    }
}
