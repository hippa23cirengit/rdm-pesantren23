<?php

namespace App\Modules\Homeroom\Http\Controllers;

use App\Modules\Academic\Models\Classroom;
use App\Modules\Homeroom\Actions\SaveHomeroomNotesAction;
use App\Modules\Homeroom\Http\Requests\SaveHomeroomNotesRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class SaveHomeroomNotesController
{
    public function __invoke(
        SaveHomeroomNotesRequest $request,
        SaveHomeroomNotesAction $action,
    ): RedirectResponse {
        $classroom = Classroom::query()->findOrFail((int) $request->validated('classroom_id'));
        Gate::authorize('manage', $classroom);

        /** @var array<int|string, ?string> $notes */
        $notes = $request->validated('notes') ?? [];
        /** @var array<int|string, string> $statuses */
        $statuses = $request->validated('promotion_statuses') ?? [];

        $action->execute($classroom, $notes, $statuses);

        return redirect()
            ->route('homeroom.notes', ['kelas' => $classroom->id])
            ->with('status', 'Catatan wali kelas dan keputusan kenaikan berhasil disimpan.');
    }
}
