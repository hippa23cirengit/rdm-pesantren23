<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Models\User;
use App\Modules\AccessControl\Actions\DeleteUserAction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DeleteUserController
{
    public function __invoke(
        Request $request,
        User $user,
        DeleteUserAction $action,
    ): RedirectResponse {
        Gate::authorize('access_control.users.manage');

        /** @var User $actor */
        $actor = $request->user();
        $name = $user->name;

        $action->execute($user, $actor);

        return redirect()
            ->route('users.index')
            ->with('status', 'Akun "'.$name.'" berhasil dihapus.');
    }
}
