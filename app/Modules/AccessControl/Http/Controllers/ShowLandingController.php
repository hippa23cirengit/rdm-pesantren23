<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Modules\AccessControl\Support\InitialSetupState;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class ShowLandingController
{
    public function __invoke(): RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        if (InitialSetupState::needsSetup()) {
            return redirect()->route('setup.index');
        }

        return redirect()->route('login');
    }
}
