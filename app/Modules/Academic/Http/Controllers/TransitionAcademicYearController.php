<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\TransitionAcademicYearAction;
use App\Modules\Academic\Http\Requests\TransitionAcademicYearRequest;
use App\Modules\Academic\Models\AcademicPeriod;
use Illuminate\Http\RedirectResponse;

class TransitionAcademicYearController
{
    public function __invoke(TransitionAcademicYearRequest $request, TransitionAcademicYearAction $action): RedirectResponse
    {
        $sourcePeriod = AcademicPeriod::active();
        if ($sourcePeriod === null) {
            return redirect()
                ->route('academic.index')
                ->withErrors(['academic_year' => 'Belum ada tahun pelajaran aktif sebagai acuan kenaikan.']);
        }

        $result = $action->execute($sourcePeriod, $request->validated());

        return redirect()
            ->route('academic.index')
            ->with(
                'status',
                "Tahun pelajaran {$result['period']->label()} berhasil dibuka: {$result['promoted_count']} santri naik tingkat, {$result['retained_count']} tinggal kelas, {$result['graduated_count']} alumni. Arsip tahun sebelumnya tetap utuh.",
            );
    }
}
