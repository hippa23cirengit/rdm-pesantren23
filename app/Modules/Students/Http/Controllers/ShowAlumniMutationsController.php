<?php

namespace App\Modules\Students\Http\Controllers;

use App\Modules\Students\Queries\StudentsPrototypeQuery;
use Illuminate\Contracts\View\View;

class ShowAlumniMutationsController
{
    public function __invoke(StudentsPrototypeQuery $query): View
    {
        return view('students.alumni', $query->get());
    }
}
