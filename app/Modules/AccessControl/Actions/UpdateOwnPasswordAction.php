<?php

namespace App\Modules\AccessControl\Actions;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UpdateOwnPasswordAction
{
    public function __construct(private readonly RecordActivityAction $activity) {}

    /**
     * Perbarui kata sandi milik pengguna yang sedang login dan catat ke log aktivitas.
     */
    public function execute(User $user, string $newPassword): void
    {
        $user->forceFill([
            'password' => Hash::make($newPassword),
            'encrypted_password' => $newPassword,
            'remember_token' => Str::random(60),
        ])->save();

        $user->loadMissing('roles:id,name');
        $level = $user->roles->pluck('name')->implode(', ') ?: 'Pengguna';

        $this->activity->execute(
            $user,
            $user->name,
            $level,
            'Mengubah kata sandi akun secara mandiri',
        );
    }
}
