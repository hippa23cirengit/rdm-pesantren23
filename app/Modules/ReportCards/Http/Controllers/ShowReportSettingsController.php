<?php

namespace App\Modules\ReportCards\Http\Controllers;

use App\Modules\Academic\Queries\AcademicQuery;
use Illuminate\Contracts\View\View;

class ShowReportSettingsController
{
    public function __invoke(AcademicQuery $query): View
    {
        return view('report-cards.settings', $query->get());
    }
}
