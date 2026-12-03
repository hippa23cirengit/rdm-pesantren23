<?php

namespace App\Modules\Students\Http\Controllers;

use App\Modules\Academic\Models\Classroom;
use App\Modules\Students\Actions\StoreStudentAction;
use App\Modules\Students\Http\Requests\StoreStudentRequest;
use Illuminate\Http\RedirectResponse;

class StoreStudentController
{
    public function __invoke(StoreStudentRequest $request, StoreStudentAction $action): RedirectResponse
    {
        $validated = $request->validated();
        $classroom = Classroom::query()->findOrFail((int) $validated['classroom_id']);

        $student = $action->execute($classroom, $validated);

        return redirect()
            ->route('students.index', ['rombel' => $classroom->id])
            ->with('status', 'Santri "'.$student->name.'" berhasil ditambahkan ke kelas '.$classroom->name.'.');
    }
}
