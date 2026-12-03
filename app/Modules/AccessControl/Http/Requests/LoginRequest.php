<?php

namespace App\Modules\AccessControl\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'login.required' => 'Email, NUPTK, NIK, atau NPSN wajib diisi.',
            'login.string' => 'Identitas masuk harus berupa teks.',
            'login.max' => 'Identitas masuk maksimal 255 karakter.',
            'password.required' => 'Kata sandi wajib diisi.',
        ];
    }
}
