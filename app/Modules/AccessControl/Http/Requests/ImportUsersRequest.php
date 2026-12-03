<?php

namespace App\Modules\AccessControl\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImportUsersRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('access_control.users.manage') ?? false;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'excel_file' => ['required', 'file', 'mimes:xlsx,csv,txt', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'excel_file.required' => 'Pilih file Excel (.xlsx atau .csv) terlebih dahulu.',
            'excel_file.mimes' => 'Format file harus .xlsx atau .csv.',
            'excel_file.max' => 'Ukuran file maksimal 5 MB.',
        ];
    }
}
