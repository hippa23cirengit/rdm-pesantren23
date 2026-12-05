<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Modules\AccessControl\Support\InitialSetupState;
use Illuminate\Contracts\View\View;

class ShowLoginController
{
    public function __invoke(): View
    {
        return view('access-control.login', [
            'needsInitialSetup' => InitialSetupState::needsSetup(),
        ]);
    }
}
