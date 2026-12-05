<?php

namespace App\Modules\AccessControl\Actions;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CreateUserAction
{
    /**
     * Simpan akun guru/staf baru beserta relasi perannya jika ada dalam satu transaksi.
     *
     * @param  array{name: string, email: string, nuptk: ?string, nik: ?string, password?: ?string, roles?: list<int|string>, is_active: bool}  $data
     */
    public function execute(array $data): User
    {
        return DB::transaction(function () use ($data): User {
            $rawPassword = $data['password'] ?? null;
            $password = ($rawPassword !== null && $rawPassword !== '')
                ? $rawPassword
                : User::resolvedDefaultPassword();

            $user = User::query()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'nuptk' => $data['nuptk'],
                'nik' => $data['nik'],
                'password' => Hash::make($password),
                'encrypted_password' => $password,
                'is_active' => $data['is_active'],
            ]);

            if (! empty($data['roles'])) {
                $user->roles()->sync($data['roles']);
            }

            return $user;
        });
    }
}
