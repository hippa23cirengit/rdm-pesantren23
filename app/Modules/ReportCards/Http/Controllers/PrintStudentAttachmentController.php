<?php

namespace App\Modules\ReportCards\Http\Controllers;

use App\Modules\ReportCards\Queries\ReportCardsQuery;
use App\Modules\Students\Models\Student;
use Illuminate\Contracts\View\View;

class PrintStudentAttachmentController
{
    public function __invoke(Student $student, ReportCardsQuery $query): View
    {
        return view('pdf.lampiran', $query->forStudent($student->id));
    }
}
