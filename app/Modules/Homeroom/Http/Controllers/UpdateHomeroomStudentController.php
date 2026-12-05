<?php

namespace App\Modules\Homeroom\Http\Controllers;

use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Students\Actions\UpdateStudentAction;
use App\Modules\Students\Http\Requests\UpdateStudentRequest;
use App\Modules\Students\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class UpdateHomeroomStudentController
{
    public function __invoke(
        UpdateStudentRequest $request,
        Student $student,
        UpdateStudentAction $action,
    ): RedirectResponse {
        $activePeriod = AcademicPeriod::active();
        $enrollment = $activePeriod !== null
            ? $student->enrollments()->where('academic_period_id', $activePeriod->id)->where('is_active', true)->first()
            : null;

        $classroom = $enrollment !== null ? Classroom::query()->find($enrollment->classroom_id) : null;
        if ($classroom === null) {
            abort(403, 'Santri tidak terdaftar pada rombel aktif yang Anda ampu.');
        }

        Gate::authorize('manage', $classroom);

        $action->execute($student, $request->validated());

        return redirect()
            ->route('homeroom.students', $classroom !== null ? ['kelas' => $classroom->id] : [])
            ->with('status', 'Biodata santri "'.$student->name.'" berhasil diperbarui.');
    }
}
