<?php

namespace App\Modules\AccessControl\Actions;

use App\Models\User;
use Illuminate\Validation\ValidationException;

class ToggleUserStatusAction
{
    /**
     * Ubah status aktif/nonaktif akun pengguna lain secara aman.
     */
    public function execute(User $actor, User $target): User
    {
        if ($target->isLockedSuperAdmin()) {
            throw ValidationException::withMessages([
                'status' => 'Akun Super Admin Tunggal dikunci dan tidak dapat dinonaktifkan.',
            ]);
        }

        if ($actor->id === $target->id && $target->is_active) {
            throw ValidationException::withMessages([
                'status' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.',
            ]);
        }

        $target->update([
            'is_active' => ! $target->is_active,
        ]);

        return $target;
    }
}
