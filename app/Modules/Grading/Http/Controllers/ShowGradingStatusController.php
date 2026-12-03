<?php

namespace App\Modules\Grading\Http\Controllers;

use App\Modules\Grading\Queries\GradingStatusQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowGradingStatusController
{
    public function __invoke(Request $request, GradingStatusQuery $query): View
    {
        $classroomId = $request->integer('kelas') ?: null;

        return view('grading.status', $query->get($classroomId, $request->user()));
    }
}
