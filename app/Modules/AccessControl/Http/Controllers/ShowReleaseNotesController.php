<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Modules\AccessControl\Queries\ReleaseNotesQuery;
use Illuminate\Contracts\View\View;

class ShowReleaseNotesController
{
    public function __invoke(ReleaseNotesQuery $query): View
    {
        return view('access-control.release-notes', $query->get());
    }
}
