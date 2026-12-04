<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Models\Curriculum;
use Illuminate\Contracts\View\View;

class EditCurriculumController
{
    public function __invoke(Curriculum $curriculum): View
    {
        return view('academic.curriculums-edit', [
            'curriculum' => $curriculum,
        ]);
    }
}
