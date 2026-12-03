<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\DeleteSubjectGroupAction;
use App\Modules\Academic\Models\SubjectGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class DeleteSubjectGroupController
{
    public function __invoke(SubjectGroup $subjectGroup, DeleteSubjectGroupAction $action): RedirectResponse
    {
        Gate::authorize('academic.subjects.manage');

        $name = $subjectGroup->name;
        $action->execute($subjectGroup);

        return redirect()
            ->route('academic.subjects', ['tab' => 'kelompok'])
            ->with('status', 'Kelompok mapel "'.$name.'" berhasil dihapus.');
    }
}
