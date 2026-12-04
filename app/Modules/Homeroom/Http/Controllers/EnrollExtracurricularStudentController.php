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
            $user !== null && $extracurricular->coordinator_id === $user->id,
            403,
        );

        $period = AcademicPeriod::active();
        if ($period === null) {
            return redirect()
                ->route('homeroom.extracurricular-duty', ['ekskul' => $extracurricular->id])
                ->withErrors(['period' => 'Periode akademik aktif belum dikonfigurasi.']);
        }

        $validated = $request->validated();
        $rawIds = is_array($validated['student_ids'] ?? null)
            ? array_values(array_map('intval', $validated['student_ids']))
            : [(int) $validated['student_id']];

        if (count($rawIds) === 1) {
            $student = Student::query()->findOrFail($rawIds[0]);
            $action->execute($period, $extracurricular, $student);

            return redirect()
                ->route('homeroom.extracurricular-duty', ['ekskul' => $extracurricular->id])
                ->with('status', 'Santri "'.$student->name.'" berhasil didaftarkan ke '.$extracurricular->name.'.');
        }

        $added = $action->executeMany($period, $extracurricular, $rawIds);

        return redirect()
            ->route('homeroom.extracurricular-duty', ['ekskul' => $extracurricular->id])
            ->with('status', $added.' santri berhasil didaftarkan ke '.$extracurricular->name.'.');
    }
}
