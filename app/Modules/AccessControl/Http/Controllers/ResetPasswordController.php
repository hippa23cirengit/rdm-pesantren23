<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Modules\AccessControl\Actions\ResetPasswordAction;
use App\Modules\AccessControl\Http\Requests\ResetPasswordRequest;
use Illuminate\Http\RedirectResponse;

class ResetPasswordController
{
    public function __invoke(ResetPasswordRequest $request, ResetPasswordAction $action): RedirectResponse
    {
        $message = $action->execute([
            'token' => $request->string('token')->toString(),
            'email' => $request->string('email')->toString(),
            'password' => $request->string('password')->toString(),
            'password_confirmation' => $request->string('password_confirmation')->toString(),
        ]);

        return redirect()->route('login')->with('status', $message);
    }
}
