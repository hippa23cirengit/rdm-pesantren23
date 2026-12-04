<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\UpdateClassroomAction;
use App\Modules\Academic\Http\Requests\UpdateClassroomRequest;
use App\Modules\Academic\Models\Classroom;
use Illuminate\Http\RedirectResponse;

class UpdateClassroomController
{
    public function __invoke(
        UpdateClassroomRequest $request,
        Classroom $classroom,
        UpdateClassroomAction $action,
    ): RedirectResponse {
        $updated = $action->execute($classroom, $request->validated());

        return redirect()
            ->route('academic.classrooms')
            ->with('status', 'Rombel "'.$updated->name.'" berhasil diperbarui.');
    }
}
