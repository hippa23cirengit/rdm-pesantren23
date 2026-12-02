<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Queries\AcademicPrototypeQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowTeachingAssignmentsController
{
    public function __invoke(Request $request, AcademicPrototypeQuery $query): View
    {
        $classroom = $request->query('kelas');

        return view('academic.assignments', $query->get(
            is_string($classroom) ? $classroom : null,
        ));
    }
}
