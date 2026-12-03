<?php

namespace App\Modules\Students\Http\Controllers;

use App\Modules\Students\Actions\UpdateStudentAction;
use App\Modules\Students\Http\Requests\UpdateStudentRequest;
use App\Modules\Students\Models\Student;
use Illuminate\Http\RedirectResponse;

class UpdateStudentController
{
    public function __invoke(
        UpdateStudentRequest $request,
        Student $student,
        UpdateStudentAction $action,
    ): RedirectResponse {
        $validated = $request->validated();
        $classroomId = isset($validated['classroom_id']) && $validated['classroom_id'] !== ''
            ? (int) $validated['classroom_id']
            : null;

        $action->execute($student, $validated, $classroomId);

        return redirect()
            ->route('students.show', $student)
            ->with('status', 'Biodata santri "'.$student->name.'" berhasil diperbarui.');
    }
}
