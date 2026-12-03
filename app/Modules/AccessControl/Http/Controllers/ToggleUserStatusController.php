<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Models\User;
use App\Modules\AccessControl\Actions\ToggleUserStatusAction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ToggleUserStatusController
{
    public function __invoke(Request $request, User $user, ToggleUserStatusAction $action): RedirectResponse
    {
        abort_unless($request->user()->can('update', $user), 403);

        $updated = $action->execute($request->user(), $user);
        $label = $updated->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('users.index')
            ->with('status', "Akun {$updated->name} berhasil {$label}.");
    }
}
