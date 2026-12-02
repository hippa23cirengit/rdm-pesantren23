<?php

namespace App\Modules\Homeroom\Http\Controllers;

use App\Modules\Homeroom\Queries\HomeroomPrototypeQuery;
use Illuminate\Contracts\View\View;

class ShowHomeroomController
{
    public function __invoke(HomeroomPrototypeQuery $query): View
    {
        return view('homeroom.index', $query->get());
    }
}
