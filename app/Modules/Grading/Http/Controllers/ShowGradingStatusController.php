<?php

namespace App\Modules\Grading\Http\Controllers;

use App\Modules\Homeroom\Queries\HomeroomPrototypeQuery;
use Illuminate\Contracts\View\View;

class ShowGradingStatusController
{
    public function __invoke(HomeroomPrototypeQuery $query): View
    {
        return view('grading.status', $query->get());
    }
}
