<?php

namespace App\Modules\Students\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class ShowStudentPromotionsController
{
    public function __invoke(): RedirectResponse
    {
        return redirect()->route('academic.index', ['tab' => 'tahun-pelajaran']);
    }
}
