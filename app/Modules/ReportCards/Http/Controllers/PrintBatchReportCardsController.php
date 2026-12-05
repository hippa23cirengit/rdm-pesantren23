<?php

namespace App\Modules\ReportCards\Http\Controllers;

use App\Modules\Academic\Models\Classroom;
use App\Modules\ReportCards\Queries\ReportCardsQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PrintBatchReportCardsController
{
    public function __invoke(Request $request, Classroom $classroom, ReportCardsQuery $query): View
    {
        Gate::authorize('exportReportCards', $classroom);

        return view('pdf.rapor', $query->get($request->user(), $classroom->id));
    }
}
