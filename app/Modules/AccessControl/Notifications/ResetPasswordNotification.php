<?php

namespace App\Modules\AccessControl\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPassword
{
    /**
     * Bangun pesan email reset kata sandi dalam Bahasa Indonesia.
     */
    protected function buildMailMessage($url): MailMessage
    {
        $expireMinutes = config('auth.passwords.'.config('auth.defaults.passwords').'.expire', 60);

        return (new MailMessage)
            ->subject('Atur Ulang Kata Sandi — RDM MTs Persis 23')
            ->greeting('Assalamu\'alaikum,')
            ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun RDM Internal Anda.')
            ->action('Atur Ulang Kata Sandi', $url)
            ->line("Tautan ini berlaku selama {$expireMinutes} menit.")
            ->line('Jika Anda tidak mengajukan permintaan ini, abaikan email ini dan kata sandi Anda tetap aman.');
    }
}
