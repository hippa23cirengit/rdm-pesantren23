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
     * @param  array{name: string, email?: ?string, nuptk?: ?string, nik?: ?string, password?: ?string, is_active?: bool}  $data
     */
    public function execute(User $actor, User $target, array $data): User
    {
        if ($target->isLockedSuperAdmin()) {
            $attemptsLoginChange = (array_key_exists('email', $data) && $data['email'] !== $target->email)
                || (array_key_exists('nuptk', $data) && $data['nuptk'] !== $target->nuptk)
                || (array_key_exists('nik', $data) && $data['nik'] !== $target->nik)
                || (isset($data['password']) && trim($data['password']) !== '')
                || (array_key_exists('is_active', $data) && ! $data['is_active']);

            if ($attemptsLoginChange) {
                throw ValidationException::withMessages([
                    'login' => 'Data login dan status aktif akun Super Admin Tunggal dikunci; hanya nama akun yang dapat diperbarui.',
                ]);
            }

            return DB::transaction(function () use ($target, $data): User {
                $target->update([
                    'name' => $data['name'],
                ]);
                $target->flushPermissionCache();

                return $target;
            });
        }

        $isActive = (bool) ($data['is_active'] ?? $target->is_active);
        if ($actor->id === $target->id && ! $isActive) {
            throw ValidationException::withMessages([
                'is_active' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.',
            ]);
        }

        return DB::transaction(function () use ($target, $data, $isActive): User {
            $attributes = [
                'name' => $data['name'],
                'email' => $data['email'] ?? $target->email,
                'nuptk' => $data['nuptk'] ?? null,
                'nik' => $data['nik'] ?? null,
                'is_active' => $isActive,
            ];

            if (isset($data['password']) && trim($data['password']) !== '') {
                $attributes['password'] = Hash::make($data['password']);
                $attributes['encrypted_password'] = $data['password'];
            }

            $target->update($attributes);
            $target->flushPermissionCache();

            return $target;
        });
    }
}
