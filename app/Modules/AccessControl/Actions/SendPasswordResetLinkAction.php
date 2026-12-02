<?php

namespace App\Modules\AccessControl\Actions;

use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class SendPasswordResetLinkAction
{
    /**
     * Kirim tautan pengaturan ulang kata sandi ke email pengguna.
     */
    public function execute(string $email): string
    {
        $status = Password::broker()->sendResetLink([
            'email' => trim($email),
        ]);

        if ($status !== Password::RESET_LINK_SENT) {
            $message = match ($status) {
                Password::INVALID_USER => 'Alamat email tersebut tidak terdaftar pada sistem.',
                Password::RESET_THROTTLED => 'Permintaan reset kata sandi terlalu sering. Silakan tunggu sebentar.',
                default => 'Gagal mengirim tautan pengaturan ulang kata sandi.',
            };

            throw ValidationException::withMessages([
                'email' => $message,
            ]);
        }

        return 'Tautan pengaturan ulang kata sandi telah dikirim ke email Anda.';
    }
}
