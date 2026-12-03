<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Queries\AcademicQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowSubjectsController
{
    public function __invoke(Request $request, AcademicQuery $query): View
    {
        $tab = $request->query('tab') === 'kelompok' ? 'kelompok' : 'mapel';

        return view('academic.subjects', array_merge($query->get(), [
            'activeTab' => $tab,
        ]));
    }
}
