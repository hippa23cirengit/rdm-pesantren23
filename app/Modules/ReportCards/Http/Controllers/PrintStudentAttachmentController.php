<?php

namespace App\Modules\ReportCards\Http\Controllers;

use App\Modules\ReportCards\Actions\AuthorizeReportCardPrintAction;
use App\Modules\ReportCards\Queries\ReportCardsQuery;
use App\Modules\Students\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PrintStudentAttachmentController
{
    public function __invoke(
        Request $request,
        Student $student,
        ReportCardsQuery $query,
        AuthorizeReportCardPrintAction $authorizer,
    ): View {
        $periodId = $request->integer('periode') ?: null;
        $authorizer->execute($request->user(), student: $student, periodId: $periodId);

        return view('pdf.lampiran', $query->forStudent($student->id, $periodId));
    }
}
