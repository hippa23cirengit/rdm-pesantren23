<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\SaveClassroomAction;
use App\Modules\Academic\Http\Requests\StoreClassroomRequest;
use App\Modules\Academic\Models\AcademicPeriod;
use Illuminate\Http\RedirectResponse;

class StoreClassroomController
{
    public function __invoke(StoreClassroomRequest $request, SaveClassroomAction $action): RedirectResponse
    {
        $period = AcademicPeriod::active();
        if ($period === null) {
            return redirect()
                ->route('academic.classrooms')
                ->withErrors(['period' => 'Periode akademik aktif belum diatur.']);
        }

        $validated = $request->validated();

        $classroom = $action->execute($period, [
            'curriculum_id' => isset($validated['curriculum_id']) && $validated['curriculum_id'] !== ''
                ? (int) $validated['curriculum_id']
                : null,
            'grade_level' => (string) $validated['grade_level'],
            'name' => (string) $validated['name'],
            'homeroom_teacher_id' => isset($validated['homeroom_teacher_id']) && $validated['homeroom_teacher_id'] !== ''
                ? (int) $validated['homeroom_teacher_id']
                : null,
        ]);

        return redirect()
            ->route('academic.classrooms')
            ->with('status', 'Rombel "'.$classroom->name.'" berhasil ditambahkan.');
    }
}
