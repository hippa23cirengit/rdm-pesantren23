<?php

namespace App\Modules\Homeroom\Http\Controllers;

use App\Modules\Homeroom\Queries\HomeroomQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowExtracurricularsController
{
    public function __invoke(Request $request, HomeroomQuery $query): View
    {
        return view('homeroom.extracurriculars', $query->get($request->user()));
    }
}
