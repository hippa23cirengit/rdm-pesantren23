<?php

namespace App\Modules\Homeroom\Http\Controllers;

use App\Modules\Academic\Models\Classroom;
use App\Modules\Homeroom\Actions\DeleteStudentAchievementAction;
use App\Modules\Homeroom\Models\StudentAchievement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class DeleteStudentAchievementController
{
    public function __invoke(
        StudentAchievement $achievement,
        DeleteStudentAchievementAction $action,
    ): RedirectResponse {
        Gate::authorize('homeroom.progress.view');

        $classroom = Classroom::query()->findOrFail($achievement->classroom_id);
        Gate::authorize('manage', $classroom);

        $action->execute($achievement);

        return redirect()
            ->route('homeroom.achievements', ['kelas' => $classroom->id])
            ->with('status', 'Catatan prestasi berhasil dihapus.');
    }
}
