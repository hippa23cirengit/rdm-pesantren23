<?php

namespace App\Modules\ReportCards\Http\Controllers;

use App\Modules\ReportCards\Queries\ReportCardsQuery;
use App\Modules\Students\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PrintStudentReportCardController
{
    public function __invoke(Request $request, Student $student, ReportCardsQuery $query): View
    {
        $periodId = $request->integer('periode') ?: null;

        return view('pdf.rapor', $query->forStudent($student->id, $periodId));
    }
}
