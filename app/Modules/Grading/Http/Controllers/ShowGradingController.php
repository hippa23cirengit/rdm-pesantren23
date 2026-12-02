<?php

namespace App\Modules\Grading\Http\Controllers;

use App\Modules\Grading\Queries\GradingPrototypeQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowGradingController
{
    public function __invoke(Request $request, GradingPrototypeQuery $query): View
    {
        $subject = $request->query('mapel');
        $classroom = $request->query('kelas');
        $tab = $request->query('tab');

        return view('grading.index', $query->get(
            subjectCode: is_string($subject) ? $subject : null,
            classroom: is_string($classroom) ? $classroom : null,
            tab: is_string($tab) ? $tab : null,
        ));
    }
}
