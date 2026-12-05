<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ShowChangePasswordController
{
    public function __invoke(Request $request): View
    {
        $account = $request->user();

        return view('access-control.change-password', [
            'account' => $account,
            'usesDefaultPassword' => $account !== null && Hash::check(User::DEFAULT_PASSWORD, $account->password),
        ]);
    }
}
