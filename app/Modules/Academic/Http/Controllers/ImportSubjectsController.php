<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\ImportSubjectsAction;
use App\Modules\Academic\Http\Requests\ImportSubjectsRequest;
use App\Modules\Academic\Models\Curriculum;
use Illuminate\Http\RedirectResponse;

class ImportSubjectsController
{
    public function __invoke(ImportSubjectsRequest $request, ImportSubjectsAction $action): RedirectResponse
    {
        $file = $request->file('excel_file');
        $defaultId = Curriculum::ensureDefaultExists()->id;
        $curriculumId = $request->integer('curriculum_id') ?: $defaultId;
        $stats = $action->execute($file->getPathname(), $file->getClientOriginalExtension(), $curriculumId);
        $params = $curriculumId !== $defaultId ? ['kurikulum' => $curriculumId] : [];

        return redirect()
            ->route('academic.subjects', $params)
            ->with('status', "Impor mata pelajaran selesai: {$stats['created']} mapel baru dan {$stats['updated']} mapel diperbarui.");
    }
}
