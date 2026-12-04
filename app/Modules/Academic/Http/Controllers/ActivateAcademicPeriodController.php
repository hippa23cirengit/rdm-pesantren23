<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\SwitchAcademicPeriodAction;
use App\Modules\Academic\Models\AcademicPeriod;
use Illuminate\Http\RedirectResponse;

class ActivateAcademicPeriodController
{
    public function __invoke(AcademicPeriod $period, SwitchAcademicPeriodAction $action): RedirectResponse
    {
        $activated = $action->execute($period);

        return redirect()
            ->route('academic.index')
            ->with('status', "Periode aktif sekarang: {$activated->label()}.");
    }
}
