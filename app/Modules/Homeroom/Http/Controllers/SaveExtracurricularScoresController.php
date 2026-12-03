<?php

namespace App\Modules\Homeroom\Http\Controllers;

use App\Modules\Homeroom\Actions\SaveExtracurricularScoresAction;
use App\Modules\Homeroom\Http\Requests\SaveExtracurricularScoresRequest;
use App\Modules\Homeroom\Models\Extracurricular;
use Illuminate\Http\RedirectResponse;

class SaveExtracurricularScoresController
{
    public function __invoke(
        SaveExtracurricularScoresRequest $request,
        Extracurricular $extracurricular,
        SaveExtracurricularScoresAction $action,
    ): RedirectResponse {
        $user = $request->user();
        abort_unless(
            $user !== null && ($user->can('academic.subjects.manage') || $extracurricular->coordinator_id === $user->id),
            403,
        );

        /** @var array<int|string, array{score?: int|string|null, predicate?: ?string, note?: ?string}> $records */
        $records = $request->validated('records') ?? [];
        $action->execute($extracurricular, $records);

        return redirect()
            ->route('homeroom.extracurricular-duty', ['ekskul' => $extracurricular->id])
            ->with('status', 'Nilai ekstrakurikuler '.$extracurricular->name.' berhasil disimpan.');
    }
}
