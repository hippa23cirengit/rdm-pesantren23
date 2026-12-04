<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\DeleteClassroomAction;
use App\Modules\Academic\Models\Classroom;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class DeleteClassroomController
{
    public function __invoke(Classroom $classroom, DeleteClassroomAction $action): RedirectResponse
    {
        Gate::authorize('academic.subjects.manage');

        $name = $classroom->name;
        $action->execute($classroom);

        return redirect()
            ->route('academic.classrooms')
            ->with('status', 'Rombel "'.$name.'" berhasil dihapus.');
    }
}
