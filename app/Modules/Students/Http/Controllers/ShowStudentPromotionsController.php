<?php

namespace App\Modules\Students\Http\Controllers;

use App\Modules\Students\Queries\StudentsQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowStudentPromotionsController
{
    public function __invoke(Request $request, StudentsQuery $query): View
    {
        $baseData = $query->get();
        $sourceClassroomId = $request->integer('asal') ?: $baseData['classrooms']->first()?->id;

        $filteredEnrollments = $sourceClassroomId !== null
            ? $baseData['allActiveEnrollments']->where('classroom_id', $sourceClassroomId)->values()
            : collect();

        return view('students.promotions', array_merge($baseData, [
            'sourceClassroomId' => $sourceClassroomId,
            'sourceEnrollments' => $filteredEnrollments,
        ]));
    }
}
