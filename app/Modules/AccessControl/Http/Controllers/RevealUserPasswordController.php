<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Models\User;
use App\Modules\AccessControl\Actions\RecordActivityAction;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RevealUserPasswordController
{
    public function __invoke(Request $request, User $user, RecordActivityAction $activity): JsonResponse
    {
        Gate::authorize('access_control.users.manage');

        if ($user->isLockedSuperAdmin()) {
            abort(403, 'Kata sandi Super Admin Tunggal dikunci dan tidak dapat ditampilkan.');
        }

        try {
            $plainPassword = $user->encrypted_password;
        } catch (DecryptException) {
            $plainPassword = null;
        }

        if (! is_string($plainPassword) || $plainPassword === '') {
            return response()->json([
                'status' => 'unavailable',
                'message' => 'Sandi akun lama belum tersimpan untuk pratinjau. Ubah sandi melalui Ubah Data agar dapat dilihat.',
            ]);
        }

        $actor = $request->user();
        $actor?->loadMissing('roles:id,name');
        $roleLabel = $actor?->roles->pluck('name')->implode(', ') ?: 'Administrator';

        $activity->execute(
            $actor,
            $actor?->name ?? 'Administrator',
            $roleLabel,
            "Melihat kata sandi akun {$user->name}",
        );

        return response()->json([
            'status' => 'ok',
            'password' => $plainPassword,
        ]);
    }
}
