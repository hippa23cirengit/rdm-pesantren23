<?php

namespace App\Modules\Students\Http\Controllers;

use App\Modules\Students\Queries\StudentsQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowAlumniMutationsController
{
    public function __invoke(Request $request, StudentsQuery $query): View
    {
        $selectedCategory = (string) $request->query('kategori', 'all');
        if (! in_array($selectedCategory, ['all', 'mutasi_keluar', 'graduated'], true)) {
            $selectedCategory = 'all';
        }

        return view('students.alumni', array_merge($query->get(), [
            'selectedCategory' => $selectedCategory,
        ]));
    }
}
