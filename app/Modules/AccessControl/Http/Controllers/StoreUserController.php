<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Modules\AccessControl\Actions\CreateUserAction;
use App\Modules\AccessControl\Http\Requests\StoreUserRequest;
use Illuminate\Http\RedirectResponse;

class StoreUserController
{
    public function __invoke(StoreUserRequest $request, CreateUserAction $action): RedirectResponse
    {
        $validated = $request->validated();

        $user = $action->execute([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'nuptk' => $validated['nuptk'] ?? null,
            'nik' => $validated['nik'] ?? null,
            'password' => $validated['password'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('users.index')
            ->with('status', "Akun {$user->name} berhasil ditambahkan.");
    }
}
