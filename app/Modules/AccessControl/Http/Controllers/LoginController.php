<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Modules\AccessControl\Actions\LoginAction;
use App\Modules\AccessControl\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;

class LoginController
{
    public function __invoke(LoginRequest $request, LoginAction $action): RedirectResponse
    {
        $action->execute(
            identifier: $request->string('login')->toString(),
            password: $request->string('password')->toString(),
            remember: $request->boolean('remember'),
            ipAddress: (string) $request->ip(),
        );

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }
}
