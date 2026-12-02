<?php

namespace App\Modules\ReportCards\Http\Controllers;

use App\Modules\ReportCards\Queries\ReportCardsPrototypeQuery;
use Illuminate\Contracts\View\View;

class ShowReportSettingsController
{
    public function __invoke(ReportCardsPrototypeQuery $query): View
    {
        return view('report-cards.settings', $query->get());
    }
}
