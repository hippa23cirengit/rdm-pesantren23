<?php

namespace App\Modules\ReportCards\Http\Controllers;

use App\Modules\ReportCards\Queries\ReportCardsQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowReportCardsController
{
    public function __invoke(Request $request, ReportCardsQuery $query): View
    {
        $periodId = $request->integer('periode') ?: null;
        $gradeLevel = $request->string('tingkat')->trim()->value() ?: null;
        $classroomId = $request->integer('kelas') ?: null;
        $previewStudentId = $request->integer('santri') ?: null;
        $search = $request->string('q')->trim()->value() ?: null;

        return view('report-cards.index', $query->get(
            $request->user(),
            $classroomId,
            $previewStudentId,
            $gradeLevel,
            $search,
            $periodId,
        ));
    }
}
