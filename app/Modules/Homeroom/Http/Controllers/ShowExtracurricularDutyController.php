<?php

namespace App\Modules\Homeroom\Http\Controllers;

use App\Modules\Homeroom\Queries\HomeroomQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowExtracurricularDutyController
{
    public function __invoke(Request $request, HomeroomQuery $query): View
    {
        $extracurricularId = $request->integer('ekskul') ?: null;

        return view('homeroom.extracurricular-duty', $query->get(
            user: $request->user(),
            extracurricularId: $extracurricularId,
        ));
    }
}
