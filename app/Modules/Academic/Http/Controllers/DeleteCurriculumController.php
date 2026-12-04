<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\DeleteCurriculumAction;
use App\Modules\Academic\Models\Curriculum;
use Illuminate\Http\RedirectResponse;

class DeleteCurriculumController
{
    public function __invoke(Curriculum $curriculum, DeleteCurriculumAction $action): RedirectResponse
    {
        $name = $curriculum->name;
        $action->execute($curriculum);

        return redirect()
            ->route('academic.subjects', ['tab' => 'kurikulum'])
            ->with('status', "Kurikulum \"{$name}\" berhasil dihapus.");
    }
}
