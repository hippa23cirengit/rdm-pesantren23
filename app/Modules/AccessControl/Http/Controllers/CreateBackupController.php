<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Modules\AccessControl\Actions\CreateBackupAction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CreateBackupController
{
    public function __invoke(Request $request, CreateBackupAction $action): RedirectResponse
    {
        Gate::authorize('access_control.users.manage');

        $filename = $action->execute($request->user());

        return redirect()
            ->route('access-control.backup')
            ->with('status', 'File cadangan "'.$filename.'" berhasil dibuat.');
    }
}
