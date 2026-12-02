<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Queries\AcademicPrototypeQuery;
use Illuminate\Contracts\View\View;

class ShowSubjectsController
{
    public function __invoke(AcademicPrototypeQuery $query): View
    {
        return view('academic.subjects', $query->get());
    }
}
