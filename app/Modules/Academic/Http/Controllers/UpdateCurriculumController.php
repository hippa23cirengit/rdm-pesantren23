<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\SaveCurriculumAction;
use App\Modules\Academic\Http\Requests\SaveCurriculumRequest;
use App\Modules\Academic\Models\Curriculum;
use Illuminate\Http\RedirectResponse;

class UpdateCurriculumController
{
    public function __invoke(
        SaveCurriculumRequest $request,
        Curriculum $curriculum,
        SaveCurriculumAction $action,
    ): RedirectResponse {
        $validated = $request->validated();

        $updated = $action->execute([
            'code' => (string) $validated['code'],
            'name' => (string) $validated['name'],
            'is_default' => (bool) ($validated['is_default'] ?? false),
        ], $curriculum);

        return redirect()
            ->route('academic.subjects', ['tab' => 'kurikulum'])
            ->with('status', "Kurikulum \"{$updated->name}\" berhasil diperbarui.");
    }
}
