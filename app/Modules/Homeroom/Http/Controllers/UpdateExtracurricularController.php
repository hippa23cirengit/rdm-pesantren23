<?php

namespace App\Modules\Homeroom\Http\Controllers;

use App\Modules\Homeroom\Actions\SaveExtracurricularAction;
use App\Modules\Homeroom\Http\Requests\SaveExtracurricularRequest;
use App\Modules\Homeroom\Models\Extracurricular;
use Illuminate\Http\RedirectResponse;

class UpdateExtracurricularController
{
    public function __invoke(
        SaveExtracurricularRequest $request,
        Extracurricular $extracurricular,
        SaveExtracurricularAction $action,
    ): RedirectResponse {
        $validated = $request->validated();

        $action->execute([
            'name' => (string) $validated['name'],
            'coordinator_id' => isset($validated['coordinator_id']) && $validated['coordinator_id'] !== ''
                ? (int) $validated['coordinator_id']
                : null,
            'schedule' => $validated['schedule'] ?? null,
        ], $extracurricular);

        return redirect()
            ->route('homeroom.extracurriculars')
            ->with('status', 'Ekstrakurikuler "'.$extracurricular->name.'" berhasil diperbarui.');
    }
}
