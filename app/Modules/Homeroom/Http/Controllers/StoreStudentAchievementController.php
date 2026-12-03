<?php

namespace App\Modules\Homeroom\Http\Controllers;

use App\Modules\Academic\Models\Classroom;
use App\Modules\Homeroom\Actions\StoreStudentAchievementAction;
use App\Modules\Homeroom\Http\Requests\StoreStudentAchievementRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class StoreStudentAchievementController
{
    public function __invoke(
        StoreStudentAchievementRequest $request,
        StoreStudentAchievementAction $action,
    ): RedirectResponse {
        $validated = $request->validated();
        $classroom = Classroom::query()->findOrFail((int) $validated['classroom_id']);
        Gate::authorize('manage', $classroom);

        $action->execute($classroom, [
            'student_id' => (int) $validated['student_id'],
            'type' => (string) $validated['type'],
            'title' => (string) $validated['title'],
            'year' => (string) $validated['year'],
        ]);

        return redirect()
            ->route('homeroom.achievements', ['kelas' => $classroom->id])
            ->with('status', 'Catatan prestasi santri berhasil ditambahkan.');
    }
}
