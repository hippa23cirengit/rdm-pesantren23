<?php

namespace App\Modules\Homeroom\Http\Controllers;

use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Homeroom\Actions\EnrollExtracurricularStudentAction;
use App\Modules\Homeroom\Http\Requests\EnrollExtracurricularStudentRequest;
use App\Modules\Homeroom\Models\Extracurricular;
use App\Modules\Students\Models\Student;
use Illuminate\Http\RedirectResponse;

class EnrollExtracurricularStudentController
{
    public function __invoke(
        EnrollExtracurricularStudentRequest $request,
        Extracurricular $extracurricular,
        EnrollExtracurricularStudentAction $action,
    ): RedirectResponse {
        $user = $request->user();
        abort_unless(
            $user !== null && ($user->can('academic.subjects.manage') || $extracurricular->coordinator_id === $user->id),
            403,
        );

        $period = AcademicPeriod::active();
        if ($period === null) {
            return redirect()
                ->route('homeroom.extracurricular-duty', ['ekskul' => $extracurricular->id])
                ->withErrors(['period' => 'Periode akademik aktif belum dikonfigurasi.']);
        }

        $student = Student::query()->findOrFail((int) $request->validated('student_id'));
        $action->execute($period, $extracurricular, $student);

        return redirect()
            ->route('homeroom.extracurricular-duty', ['ekskul' => $extracurricular->id])
            ->with('status', 'Santri "'.$student->name.'" berhasil didaftarkan ke '.$extracurricular->name.'.');
    }
}
