<?php

namespace App\Modules\Homeroom\Http\Controllers;

use App\Modules\Homeroom\Actions\SaveExtracurricularAction;
use App\Modules\Homeroom\Http\Requests\SaveExtracurricularRequest;
use Illuminate\Http\RedirectResponse;

class StoreExtracurricularController
{
    public function __invoke(
        SaveExtracurricularRequest $request,
        SaveExtracurricularAction $action,
    ): RedirectResponse {
        $validated = $request->validated();

        $ekskul = $action->execute([
            'name' => (string) $validated['name'],
            'coordinator_id' => isset($validated['coordinator_id']) && $validated['coordinator_id'] !== ''
                ? (int) $validated['coordinator_id']
                : null,
            'schedule' => $validated['schedule'] ?? null,
        ]);

        return redirect()
            ->route('homeroom.extracurriculars')
            ->with('status', 'Ekstrakurikuler "'.$ekskul->name.'" berhasil ditambahkan.');
    }
}
