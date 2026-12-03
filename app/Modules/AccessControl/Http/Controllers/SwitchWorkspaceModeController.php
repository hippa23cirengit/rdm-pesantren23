<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Modules\AccessControl\Actions\SwitchWorkspaceModeAction;
use App\Modules\AccessControl\Http\Requests\SwitchWorkspaceModeRequest;
use Illuminate\Http\RedirectResponse;

class SwitchWorkspaceModeController
{
    public function __invoke(SwitchWorkspaceModeRequest $request, SwitchWorkspaceModeAction $action): RedirectResponse
    {
        $action->execute(
            user: $request->user(),
            targetMode: $request->string('mode')->toString(),
            session: $request->session(),
        );

        return redirect()->route('dashboard');
    }
}
