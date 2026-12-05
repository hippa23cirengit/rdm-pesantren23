<?php

namespace App\Modules\Students\Http\Controllers;

use App\Modules\Students\Queries\StudentsQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowStudentsController
{
    public function __invoke(Request $request, StudentsQuery $query): View
    {
        $classroomId = StudentsQuery::resolveClassroomId($request->query('rombel'));
        $search = trim((string) $request->query('q', ''));

        return view('students.index', $query->get($classroomId, $search));
    }
}
