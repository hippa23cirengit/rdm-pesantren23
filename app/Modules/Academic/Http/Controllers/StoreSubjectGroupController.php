<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\SaveSubjectGroupAction;
use App\Modules\Academic\Http\Requests\SaveSubjectGroupRequest;
use Illuminate\Http\RedirectResponse;

class StoreSubjectGroupController
{
    public function __invoke(SaveSubjectGroupRequest $request, SaveSubjectGroupAction $action): RedirectResponse
    {
        $validated = $request->validated();

        $group = $action->execute([
            'name' => (string) $validated['name'],
            'sort_order' => (int) $validated['sort_order'],
        ]);

        return redirect()
            ->route('academic.subjects', ['tab' => 'kelompok'])
            ->with('status', 'Kelompok mapel "'.$group->name.'" berhasil ditambahkan.');
    }
}
