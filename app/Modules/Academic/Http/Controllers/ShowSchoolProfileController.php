<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Queries\AcademicQuery;
use Illuminate\Contracts\View\View;

class ShowSchoolProfileController
{
    public function __invoke(AcademicQuery $query): View
    {
        return view('academic.school', $query->get());
    }
}
