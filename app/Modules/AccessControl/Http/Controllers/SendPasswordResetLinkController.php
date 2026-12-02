<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Modules\AccessControl\Actions\SendPasswordResetLinkAction;
use App\Modules\AccessControl\Http\Requests\ForgotPasswordRequest;
use Illuminate\Http\RedirectResponse;

class SendPasswordResetLinkController
{
    public function __invoke(ForgotPasswordRequest $request, SendPasswordResetLinkAction $action): RedirectResponse
    {
        $message = $action->execute($request->string('email')->toString());

        return back()->with('status', $message);
    }
}
