<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Modules\AccessControl\Actions\SaveAdministrativeRolesAction;
use App\Modules\AccessControl\Http\Requests\SaveAdministrativeRolesRequest;
use Illuminate\Http\RedirectResponse;

class SaveAdministrativeRolesController
{
    public function __invoke(
        SaveAdministrativeRolesRequest $request,
        SaveAdministrativeRolesAction $action,
    ): RedirectResponse {
        /** @var array<int|string, list<int|string>> $assignments */
        $assignments = $request->validated('assignments') ?? [];
        $action->execute($request->user(), $assignments);

        return redirect()
            ->route('access-control.roles')
            ->with('status', 'Pengaturan peran admin & pimpinan berhasil disimpan.');
    }
}
