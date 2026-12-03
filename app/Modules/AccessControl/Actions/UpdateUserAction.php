<?php

namespace App\Modules\AccessControl\Actions;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UpdateUserAction
{
    /**
     * Perbarui biodata, status aktif, dan kata sandi opsional tanpa menghapus penugasan peran aktif.
     *
     * @param  array{name: string, email: string, nuptk: ?string, nik: ?string, password?: ?string, is_active: bool}  $data
     */
    public function execute(User $actor, User $target, array $data): User
    {
        if ($actor->id === $target->id && ! $data['is_active']) {
            throw ValidationException::withMessages([
                'is_active' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.',
            ]);
        }

        return DB::transaction(function () use ($target, $data): User {
            $attributes = [
                'name' => $data['name'],
                'email' => $data['email'],
                'nuptk' => $data['nuptk'],
                'nik' => $data['nik'],
                'is_active' => $data['is_active'],
            ];

            if (isset($data['password']) && trim($data['password']) !== '') {
                $attributes['password'] = Hash::make($data['password']);
            }

            $target->update($attributes);
            $target->flushPermissionCache();

            return $target;
        });
    }
}
