<?php

namespace App\Modules\Academic\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSchoolProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('academic.settings.manage') ?? false;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'nsm' => ['nullable', 'string', 'max:30'],
            'npsn' => ['nullable', 'string', 'max:30'],
            'mudir' => ['nullable', 'string', 'max:120'],
            'mudir_nip' => ['nullable', 'string', 'max:30'],
            'curriculum_head' => ['nullable', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama madrasah wajib diisi.',
        ];
    }
}
