<?php

namespace App\Modules\Students\Http\Controllers;

use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Students\Actions\ImportStudentsAction;
use App\Modules\Students\Http\Requests\ImportStudentsRequest;
use Illuminate\Http\RedirectResponse;

class ImportStudentsController
{
    public function __invoke(ImportStudentsRequest $request, ImportStudentsAction $action): RedirectResponse
    {
        $period = AcademicPeriod::active();
        if ($period === null) {
            return redirect()
                ->route('students.index')
                ->withErrors(['period' => 'Periode akademik aktif belum dikonfigurasi sebelum impor santri.']);
        }

        $file = $request->file('excel_file');
        $stats = $action->execute($period, $file->getRealPath(), $file->getClientOriginalExtension());

        return redirect()
            ->route('students.index')
            ->with('status', "Impor santri selesai: {$stats['created']} santri baru dan {$stats['updated']} santri diperbarui.");
    }
}
