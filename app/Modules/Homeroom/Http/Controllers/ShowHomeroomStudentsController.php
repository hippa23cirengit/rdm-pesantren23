<?php

namespace App\Modules\Homeroom\Http\Controllers;

use App\Modules\Homeroom\Queries\HomeroomPrototypeQuery;
use Illuminate\Contracts\View\View;

class ShowHomeroomStudentsController
{
    public function __invoke(HomeroomPrototypeQuery $query): View
    {
        return view('homeroom.students', $query->get());
    }
}
