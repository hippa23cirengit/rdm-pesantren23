<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Modules\AccessControl\Actions\LogoutAction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LogoutController
{
    public function __invoke(Request $request, LogoutAction $action): RedirectResponse
    {
        $action->execute($request);

        return redirect()->route('login');
    }
}
