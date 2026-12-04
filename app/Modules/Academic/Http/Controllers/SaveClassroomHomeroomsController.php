<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\SaveClassroomHomeroomsAction;
use App\Modules\Academic\Http\Requests\SaveClassroomHomeroomsRequest;
use App\Modules\Academic\Models\AcademicPeriod;
use Illuminate\Http\RedirectResponse;

class SaveClassroomHomeroomsController
{
    public function __invoke(
        SaveClassroomHomeroomsRequest $request,
        SaveClassroomHomeroomsAction $action,
    ): RedirectResponse {
        $period = AcademicPeriod::active();
        if ($period === null) {
            return redirect()
                ->route('academic.classrooms')
                ->withErrors(['period' => 'Periode akademik aktif belum diatur.']);
        }

        /** @var array<int|string, int|string|null> $homerooms */
        $homerooms = $request->validated('homerooms');
        /** @var array<int|string, int|string|null> $curriculums */
        $curriculums = $request->validated('curriculums') ?? [];
        $action->execute($period, $homerooms, $curriculums);

        return redirect()
            ->route('academic.classrooms')
            ->with('status', 'Pengaturan rombel dan wali kelas berhasil disimpan.');
    }
}
