<?php

namespace App\Modules\Students\Http\Controllers;

use App\Modules\Students\Queries\StudentsQuery;
use Illuminate\Contracts\View\View;

class ShowAlumniMutationsController
{
    public function __invoke(StudentsQuery $query): View
    {
        return view('students.alumni', $query->get());
    }
}
