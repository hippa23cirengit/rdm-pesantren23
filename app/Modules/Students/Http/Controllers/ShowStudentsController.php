<?php

namespace App\Modules\Students\Http\Controllers;

use App\Modules\Students\Queries\StudentsPrototypeQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowStudentsController
{
    public function __invoke(Request $request, StudentsPrototypeQuery $query): View
    {
        $selectedClassroom = $request->query('rombel');

        return view('students.index', $query->get(
            is_string($selectedClassroom) ? $selectedClassroom : null,
        ));
    }
}
