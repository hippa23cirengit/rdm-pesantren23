<?php

namespace App\Modules\Grading\Http\Controllers;

use App\Modules\Grading\Queries\GradingPrototypeQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowGradingWeightsController
{
    public function __invoke(Request $request, GradingPrototypeQuery $query): View
    {
        $subject = $request->query('mapel');
        $classroom = $request->query('kelas');

        return view('grading.weights', $query->get(
            subjectCode: is_string($subject) ? $subject : null,
            classroom: is_string($classroom) ? $classroom : null,
        ));
    }
}
