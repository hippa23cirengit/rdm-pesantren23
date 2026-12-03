<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Queries\AcademicQuery;
use Illuminate\Contracts\View\View;

class ShowClassroomsController
{
    public function __invoke(AcademicQuery $query): View
    {
        return view('academic.classrooms', $query->get());
    }
}
