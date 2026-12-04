<?php

namespace App\Shared\Rules;

use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NotLockedSuperAdmin implements ValidationRule
{
    public function __construct(
        private readonly string $dutyLabel = 'tugas akademik',
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === '') {
            return;
        }

        $user = User::query()->find((int) $value);
        if ($user !== null && $user->isLockedSuperAdmin()) {
            $fail("Akun sistem Super Admin tidak dapat ditugaskan sebagai {$this->dutyLabel}.");
        }
    }
}
