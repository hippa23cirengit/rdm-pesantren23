<?php

namespace App\Modules\Students\Http\Controllers;

use App\Modules\Students\Actions\DeleteStudentAction;
use App\Modules\Students\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DeleteStudentController
{
    public function __invoke(
        Request $request,
        Student $student,
        DeleteStudentAction $action,
    ): RedirectResponse {
        Gate::authorize('students.records.manage');

        $name = $student->name;
        $action->execute($student, $request->user());

        return redirect()
            ->route('students.index')
            ->with('status', 'Data santri "'.$name.'" berhasil dihapus.');
    }
}
