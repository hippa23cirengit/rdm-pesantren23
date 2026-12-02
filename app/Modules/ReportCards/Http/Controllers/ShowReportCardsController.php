<?php

namespace App\Modules\ReportCards\Http\Controllers;

use App\Modules\ReportCards\Queries\ReportCardsPrototypeQuery;
use Illuminate\Contracts\View\View;

class ShowReportCardsController
{
    public function __invoke(ReportCardsPrototypeQuery $query): View
    {
        return view('report-cards.index', $query->get());
    }
}
