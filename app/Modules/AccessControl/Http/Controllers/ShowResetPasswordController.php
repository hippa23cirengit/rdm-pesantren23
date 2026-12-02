<?php

namespace App\Modules\AccessControl\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowResetPasswordController
{
    public function __invoke(Request $request, string $token): View
    {
        return view('access-control.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }
}
