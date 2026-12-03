<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\ImportSubjectsAction;
use App\Modules\Academic\Http\Requests\ImportSubjectsRequest;
use Illuminate\Http\RedirectResponse;

class ImportSubjectsController
{
    public function __invoke(ImportSubjectsRequest $request, ImportSubjectsAction $action): RedirectResponse
    {
        $file = $request->file('excel_file');
        $stats = $action->execute($file->getRealPath(), $file->getClientOriginalExtension());

        return redirect()
            ->route('academic.subjects')
            ->with('status', "Impor mata pelajaran selesai: {$stats['created']} mapel baru dan {$stats['updated']} mapel diperbarui.");
    }
}
