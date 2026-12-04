<?php

namespace App\Modules\AccessControl\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $target = $this->route('user');

        return $target instanceof User && ($this->user()?->can('update', $target) ?? false);
    }

    protected function prepareForValidation(): void
    {
        $target = $this->route('user');
        if ($target instanceof User && $target->isLockedSuperAdmin()) {
            $merged = [
                'name' => trim((string) $this->input('name')),
            ];

            if ($this->exists('email')) {
                $merged['email'] = Str::lower(trim((string) $this->input('email')));
            }
            if ($this->exists('nuptk')) {
                $merged['nuptk'] = self::nullableTrim($this->input('nuptk'));
            }
            if ($this->exists('nik')) {
                $merged['nik'] = self::nullableTrim($this->input('nik'));
            }

            $this->merge($merged);

            return;
        }

        $this->merge([
            'name' => trim((string) $this->input('name')),
            'email' => Str::lower(trim((string) $this->input('email'))),
            'nuptk' => self::nullableTrim($this->input('nuptk')),
            'nik' => self::nullableTrim($this->input('nik')),
        ]);
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        /** @var User $target */
        $target = $this->route('user');

        if ($target->isLockedSuperAdmin()) {
            return [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['nullable', 'string', 'max:255'],
                'nuptk' => ['nullable', 'string', 'max:30'],
                'nik' => ['nullable', 'string', 'max:20'],
                'password' => ['nullable', 'string'],
                'is_active' => ['nullable', 'boolean'],
            ];
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($target->id), Rule::notIn([User::SUPERADMIN_EMAIL])],
            'nuptk' => ['nullable', 'string', 'max:30', Rule::unique('users', 'nuptk')->ignore($target->id), Rule::notIn([User::SUPERADMIN_NUPTK])],
            'nik' => ['nullable', 'string', 'max:20', Rule::unique('users', 'nik')->ignore($target->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email sudah terdaftar pada pengguna lain.',
            'email.not_in' => 'Email '.User::SUPERADMIN_EMAIL.' dikhususkan untuk Super Admin Tunggal.',
            'nuptk.unique' => 'NUPTK sudah terdaftar pada pengguna lain.',
            'nuptk.not_in' => 'NUPTK 121232040168 dikhususkan untuk Super Admin Tunggal.',
            'nuptk.max' => 'NUPTK maksimal 30 karakter.',
            'nik.unique' => 'NIK sudah terdaftar pada pengguna lain.',
            'nik.max' => 'NIK maksimal 20 karakter.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ];
    }

    private static function nullableTrim(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }
}
