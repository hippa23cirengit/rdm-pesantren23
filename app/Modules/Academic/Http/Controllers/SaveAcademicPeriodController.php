<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\SaveAcademicPeriodAction;
use App\Modules\Academic\Http\Requests\SaveAcademicPeriodRequest;
use Illuminate\Http\RedirectResponse;

class SaveAcademicPeriodController
{
    public function __invoke(SaveAcademicPeriodRequest $request, SaveAcademicPeriodAction $action): RedirectResponse
    {
        $validated = $request->validated();

        $period = $action->execute([
            'academic_year' => (string) $validated['academic_year'],
            'semester' => (string) $validated['semester'],
            'default_weight_nh' => (int) $validated['default_weight_nh'],
            'default_weight_pts' => (int) $validated['default_weight_pts'],
            'default_weight_pas' => (int) $validated['default_weight_pas'],
            'min_attendance_percent' => (int) $validated['min_attendance_percent'],
            'max_unfinished_subjects' => (int) $validated['max_unfinished_subjects'],
            'min_attitude_score' => (int) $validated['min_attitude_score'],
        ]);

        return redirect()
            ->route('academic.index')
            ->with('status', 'Periode aktif berhasil disimpan: '.$period->label().'.');
    }
}
