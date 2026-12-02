<?php

namespace App\Modules\Students\Http\Controllers;

use App\Modules\Students\Queries\StudentsPrototypeQuery;
use Illuminate\Contracts\View\View;

class ShowStudentPromotionsController
{
    public function __invoke(StudentsPrototypeQuery $query): View
    {
        return view('students.promotions', $query->get());
    }
}
