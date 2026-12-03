<?php

namespace App\Modules\Students\Http\Controllers;

use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Students\Actions\TransferStudentAction;
use App\Modules\Students\Http\Requests\TransferStudentRequest;
use App\Modules\Students\Models\Student;
use Illuminate\Http\RedirectResponse;

class TransferStudentController
{
    public function __invoke(TransferStudentRequest $request, TransferStudentAction $action): RedirectResponse
    {
        $period = AcademicPeriod::active();
        if ($period === null) {
            return redirect()
                ->route('students.transfers')
                ->withErrors(['period' => 'Periode akademik aktif belum dikonfigurasi.']);
        }

        $validated = $request->validated();
        $student = Student::query()->findOrFail((int) $validated['student_id']);
        $toClassroom = Classroom::query()->findOrFail((int) $validated['to_classroom_id']);

        $action->execute(
            $period,
            $student,
            $toClassroom,
            (string) ($validated['transfer_date'] ?? now()->toDateString()),
            $validated['reason'] ?? null,
        );

        return redirect()
            ->route('students.transfers')
            ->with('status', 'Santri "'.$student->name.'" berhasil dipindahkan ke kelas '.$toClassroom->name.'.');
    }
}
