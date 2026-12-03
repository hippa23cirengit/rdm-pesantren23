<?php

namespace App\Modules\Homeroom\Http\Controllers;

use App\Modules\Academic\Models\Classroom;
use App\Modules\Homeroom\Actions\SaveAttendancesAndPersonalitiesAction;
use App\Modules\Homeroom\Http\Requests\SaveAttendancesAndPersonalitiesRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class SaveAttendancesAndPersonalitiesController
{
    public function __invoke(
        SaveAttendancesAndPersonalitiesRequest $request,
        SaveAttendancesAndPersonalitiesAction $action,
    ): RedirectResponse {
        $classroom = Classroom::query()->findOrFail((int) $request->validated('classroom_id'));
        Gate::authorize('manage', $classroom);

        /** @var array<int|string, array{sick?: int|string|null, permission?: int|string|null, absent?: int|string|null}> $attendances */
        $attendances = $request->validated('attendances') ?? [];
        /** @var array<int|string, array<string, int|string|null>> $personalities */
        $personalities = $request->validated('personalities') ?? [];

        $action->execute($classroom, $attendances, $personalities);

        return redirect()
            ->route('homeroom.attendance', ['kelas' => $classroom->id])
            ->with('status', 'Rekap absensi dan kepribadian kelas '.$classroom->name.' berhasil disimpan.');
    }
}
