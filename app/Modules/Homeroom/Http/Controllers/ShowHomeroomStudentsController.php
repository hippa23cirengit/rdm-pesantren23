<?php

namespace App\Modules\Homeroom\Http\Controllers;

use App\Modules\Homeroom\Queries\HomeroomQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowHomeroomStudentsController
{
    public function __invoke(Request $request, HomeroomQuery $query): View
    {
        $classroomId = $request->integer('kelas') ?: null;

        return view('homeroom.students', $query->get($request->user(), $classroomId));
    }
}
