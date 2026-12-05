<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Modules\AccessControl\Support\InitialSetupState;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ShowLoginController
{
    public function __invoke(): View|RedirectResponse
    {
        if (InitialSetupState::needsSetup()) {
            return redirect()->route('setup.index');
        }

        return view('access-control.login');
    }
}
