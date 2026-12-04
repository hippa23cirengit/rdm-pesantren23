<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Queries\AcademicQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowSubjectsController
{
    public function __invoke(Request $request, AcademicQuery $query): View
    {
        $requestedTab = (string) $request->query('tab', 'mapel');
        $tab = in_array($requestedTab, ['kurikulum', 'kelompok', 'mapel'], true) ? $requestedTab : 'mapel';
        $selectedCurriculumId = $request->integer('kurikulum') ?: null;

        return view('academic.subjects', array_merge($query->get(selectedCurriculumId: $selectedCurriculumId), [
            'activeTab' => $tab,
        ]));
    }
}
