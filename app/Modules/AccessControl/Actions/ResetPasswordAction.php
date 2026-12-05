<?php

namespace App\Modules\AccessControl\Actions;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ResetPasswordAction
{
    /**
     * Atur ulang kata sandi pengguna berdasarkan token reset yang valid.
     *
     * @param  array{token: string, email: string, password: string, password_confirmation: string}  $credentials
     */
    public function execute(array $credentials): string
    {
        $status = Password::broker()->reset(
            $credentials,
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'encrypted_password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            },
        );

        if ($status !== Password::PASSWORD_RESET) {
            $message = match ($status) {
                Password::INVALID_TOKEN => 'Token pengaturan ulang kata sandi tidak valid atau sudah kedaluwarsa.',
                Password::INVALID_USER => 'Alamat email tidak ditemukan.',
                default => 'Kata sandi gagal diatur ulang.',
            };

            throw ValidationException::withMessages([
                'email' => $message,
            ]);
        }

        return 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru Anda.';
    }
}
