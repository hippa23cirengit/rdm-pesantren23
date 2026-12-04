<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Queries\AcademicQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowAcademicController
{
    public function __invoke(Request $request, AcademicQuery $query): View
    {
        $tab = $request->query('tab') === 'tahun-pelajaran' ? 'tahun-pelajaran' : 'pengaturan';

        return view('academic.index', $query->settings($tab));
    }
}
