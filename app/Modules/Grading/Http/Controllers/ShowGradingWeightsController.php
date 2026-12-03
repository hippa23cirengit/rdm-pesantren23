<?php

namespace App\Modules\Grading\Http\Controllers;

use App\Modules\Grading\Queries\GradingQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowGradingWeightsController
{
    public function __invoke(Request $request, GradingQuery $query): View
    {
        $subject = $request->query('mapel');
        $classroom = $request->query('kelas');

        return view('grading.weights', $query->get(
            subjectCode: is_string($subject) ? $subject : null,
            classroomName: is_string($classroom) ? $classroom : null,
            user: $request->user(),
        ));
    }
}
