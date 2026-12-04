<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\SaveCurriculumAction;
use App\Modules\Academic\Http\Requests\SaveCurriculumRequest;
use Illuminate\Http\RedirectResponse;

class StoreCurriculumController
{
    public function __invoke(SaveCurriculumRequest $request, SaveCurriculumAction $action): RedirectResponse
    {
        $validated = $request->validated();

        $curriculum = $action->execute([
            'code' => (string) $validated['code'],
            'name' => (string) $validated['name'],
            'is_default' => (bool) ($validated['is_default'] ?? false),
        ]);

        return redirect()
            ->route('academic.subjects', ['tab' => 'kurikulum'])
            ->with('status', "Kurikulum \"{$curriculum->name}\" berhasil ditambahkan.");
    }
}
