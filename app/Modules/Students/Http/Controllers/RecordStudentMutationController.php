<?php

namespace App\Modules\Students\Http\Controllers;

use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Students\Actions\RecordStudentMutationAction;
use App\Modules\Students\Http\Requests\RecordStudentMutationRequest;
use App\Modules\Students\Models\Student;
use Illuminate\Http\RedirectResponse;

class RecordStudentMutationController
{
    public function __invoke(
        RecordStudentMutationRequest $request,
        RecordStudentMutationAction $action,
    ): RedirectResponse {
        $validated = $request->validated();
        $student = Student::query()->findOrFail((int) $validated['student_id']);

        $action->execute($student, AcademicPeriod::active(), [
            'category' => (string) $validated['category'],
            'mutation_date' => (string) $validated['mutation_date'],
            'destination_school' => $validated['destination_school'] ?? null,
            'letter_number' => $validated['letter_number'] ?? null,
            'reason' => $validated['reason'] ?? null,
        ]);

        return redirect()
            ->route('students.alumni')
            ->with('status', 'Mutasi santri "'.$student->name.'" berhasil dicatat ke arsip.');
    }
}
