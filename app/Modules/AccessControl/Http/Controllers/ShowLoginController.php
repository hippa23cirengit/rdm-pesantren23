<?php

namespace App\Modules\AccessControl\Http\Controllers;

use Illuminate\Contracts\View\View;

class ShowLoginController
{
    public function __invoke(): View
    {
        return view('access-control.login');
    }
}
