<?php

namespace App\Modules\AccessControl\Http\Controllers;

use Illuminate\Contracts\View\View;

class ShowForgotPasswordController
{
    public function __invoke(): View
    {
        return view('access-control.forgot-password');
    }
}
