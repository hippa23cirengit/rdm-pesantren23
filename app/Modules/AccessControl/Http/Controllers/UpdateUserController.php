<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Models\User;
use App\Modules\AccessControl\Actions\UpdateUserAction;
use App\Modules\AccessControl\Http\Requests\UpdateUserRequest;
use Illuminate\Http\RedirectResponse;

class UpdateUserController
{
    public function __invoke(UpdateUserRequest $request, User $user, UpdateUserAction $action): RedirectResponse
    {
        $validated = $request->validated();

        $updated = $action->execute($request->user(), $user, [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'nuptk' => $validated['nuptk'] ?? null,
            'nik' => $validated['nik'] ?? null,
            'password' => $validated['password'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('users.index')
            ->with('status', "Data akun {$updated->name} berhasil diperbarui.");
    }
}
