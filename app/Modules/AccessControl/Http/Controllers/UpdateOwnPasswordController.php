<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Modules\AccessControl\Actions\UpdateOwnPasswordAction;
use App\Modules\AccessControl\Http\Requests\UpdateOwnPasswordRequest;
use Illuminate\Http\RedirectResponse;

class UpdateOwnPasswordController
{
    public function __invoke(UpdateOwnPasswordRequest $request, UpdateOwnPasswordAction $action): RedirectResponse
    {
        $action->execute(
            $request->user(),
            $request->string('password')->toString(),
        );

        return redirect()
            ->route('profile.password.edit')
            ->with('status', 'Kata sandi akun Anda berhasil diperbarui.');
    }
}
