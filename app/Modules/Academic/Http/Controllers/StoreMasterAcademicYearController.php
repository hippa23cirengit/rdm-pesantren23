<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\StoreMasterAcademicYearAction;
use App\Modules\Academic\Http\Requests\StoreMasterAcademicYearRequest;
use Illuminate\Http\RedirectResponse;

class StoreMasterAcademicYearController
{
    public function __invoke(StoreMasterAcademicYearRequest $request, StoreMasterAcademicYearAction $action): RedirectResponse
    {
        $period = $action->execute($request->validated());

        return redirect()
            ->route('academic.index', ['tab' => 'tahun-pelajaran'])
            ->with('status', "Tahun pelajaran {$period->label()} berhasil ditambahkan ke Master Tahun Pelajaran.");
    }
}
