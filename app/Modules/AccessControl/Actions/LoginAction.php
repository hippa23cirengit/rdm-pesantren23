<?php

namespace App\Modules\AccessControl\Actions;

use App\Models\User;
use App\Modules\Academic\Models\SchoolProfile;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginAction
{
    private const MAX_ATTEMPTS = 5;

    private const DECAY_SECONDS = 60;

    /**
     * Otentikasi pengguna menggunakan Email, NUPTK, NIK, NPSN, atau NSM.
     */
    public function execute(string $identifier, string $password, bool $remember, string $ipAddress): User
    {
        $normalizedIdentifier = trim($identifier);
        $throttleKey = $this->throttleKey($normalizedIdentifier, $ipAddress);

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
            event(new Lockout(request()));
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'login' => "Terlalu banyak percobaan masuk. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        $user = $this->findUserByIdentifier($normalizedIdentifier);

        if ($user === null || ! Hash::check($password, $user->password)) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

            throw ValidationException::withMessages([
                'login' => 'Email, NUPTK, NIK, NPSN, NSM, atau kata sandi tidak sesuai.',
            ]);
        }

        if (! $user->is_active) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

            throw ValidationException::withMessages([
                'login' => 'Akun Anda berstatus nonaktif. Silakan hubungi Proktor atau Kepala TU.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        Auth::login($user, $remember);

        return $user;
    }

    private function findUserByIdentifier(string $identifier): ?User
    {
        $lowercaseEmail = Str::lower($identifier);

        $user = User::query()
            ->where(function ($query) use ($identifier, $lowercaseEmail): void {
                $query->where('email', $lowercaseEmail)
                    ->orWhere('nuptk', $identifier)
                    ->orWhere('nik', $identifier);
            })
            ->first();

        if ($user !== null || $identifier === '') {
            return $user;
        }

        $school = SchoolProfile::query()
            ->where(function ($query) use ($identifier): void {
                $query->where('npsn', $identifier)
                    ->orWhere('nsm', $identifier);
            })
            ->first();

        if ($school === null) {
            return null;
        }

        $superadmin = User::query()
            ->where('is_system_superadmin', true)
            ->first();

        if ($superadmin === null) {
            return null;
        }

        $schoolIdentifiers = array_values(array_filter(
            [$school->npsn, $school->nsm],
            static fn (?string $value): bool => is_string($value) && trim($value) !== '',
        ));

        if (blank($superadmin->nuptk) || in_array($superadmin->nuptk, $schoolIdentifiers, true)) {
            return $superadmin;
        }

        return null;
    }

    private function throttleKey(string $identifier, string $ipAddress): string
    {
        return Str::transliterate(Str::lower($identifier).'|'.$ipAddress);
    }
}
