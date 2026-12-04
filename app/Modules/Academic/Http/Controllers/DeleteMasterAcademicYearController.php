<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\DeleteMasterAcademicYearAction;
use App\Modules\Academic\Models\AcademicPeriod;
use Illuminate\Http\RedirectResponse;

class DeleteMasterAcademicYearController
{
    public function __invoke(AcademicPeriod $period, DeleteMasterAcademicYearAction $action): RedirectResponse
    {
        $label = $period->label();
        $action->execute($period);

        return redirect()
            ->route('academic.index', ['tab' => 'tahun-pelajaran'])
            ->with('status', "Tahun pelajaran {$label} dihapus dari Master Tahun Pelajaran.");
    }
}
