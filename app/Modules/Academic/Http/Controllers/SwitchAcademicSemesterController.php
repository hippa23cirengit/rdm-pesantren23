<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\SwitchAcademicPeriodAction;
use App\Modules\Academic\Http\Requests\SwitchAcademicSemesterRequest;
use App\Modules\Academic\Models\AcademicPeriod;
use Illuminate\Http\RedirectResponse;

class SwitchAcademicSemesterController
{
    public function __invoke(SwitchAcademicSemesterRequest $request, SwitchAcademicPeriodAction $action): RedirectResponse
    {
        $currentPeriod = AcademicPeriod::active();
        if ($currentPeriod === null) {
            return redirect()
                ->route('academic.index')
                ->withErrors(['semester' => 'Belum ada tahun pelajaran aktif untuk dipindahkan semesternya.']);
        }

        $targetPeriod = $action->switchSemester($currentPeriod, (string) $request->validated('semester'));

        return redirect()
            ->route('academic.index')
            ->with('status', "Semester aktif dipindahkan ke {$targetPeriod->label()}. Rombel, wali kelas, dan daftar santri tetap terjaga.");
    }
}
