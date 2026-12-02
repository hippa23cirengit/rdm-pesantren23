<?php

namespace App\Modules\Homeroom\Http\Controllers;

use App\Modules\Homeroom\Queries\HomeroomPrototypeQuery;
use Illuminate\Contracts\View\View;

class ShowHomeroomAchievementsController
{
    public function __invoke(HomeroomPrototypeQuery $query): View
    {
        return view('homeroom.achievements', $query->get());
    }
}
