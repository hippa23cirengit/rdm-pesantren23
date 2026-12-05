<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Modules\AccessControl\Support\InitialSetupState;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ShowSetupController
{
    public function __invoke(): View|RedirectResponse
    {
        if (! InitialSetupState::needsSetup()) {
            return redirect()->route('login');
        }

        return view('access-control.setup');
    }
}
