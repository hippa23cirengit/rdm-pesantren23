<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\SwitchAcademicPeriodAction;
use App\Modules\Academic\Http\Requests\ActivateSelectedAcademicPeriodRequest;
use App\Modules\Academic\Models\AcademicPeriod;
use Illuminate\Http\RedirectResponse;

class ActivateSelectedAcademicPeriodController
{
    public function __invoke(ActivateSelectedAcademicPeriodRequest $request, SwitchAcademicPeriodAction $action): RedirectResponse
    {
        $academicYear = (string) $request->validated('academic_year');
        $semester = (string) $request->validated('semester');

        $existingPeriod = AcademicPeriod::query()
            ->where('academic_year', $academicYear)
            ->where('semester', $semester)
            ->first();

        if ($existingPeriod !== null) {
            $activated = $action->execute($existingPeriod);
        } else {
            $yearSource = AcademicPeriod::query()
                ->where('academic_year', $academicYear)
                ->orderByDesc('is_active')
                ->orderBy('id')
                ->firstOrFail();

            $activated = $action->switchSemester($yearSource, $semester);
        }

        return redirect()
            ->route('academic.index')
            ->with('status', "Periode aktif disimpan: {$activated->label()}.");
    }
}
