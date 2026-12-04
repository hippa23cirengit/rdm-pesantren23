<?php

namespace App\Modules\Academic\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ImportSubjectsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('academic.subjects.manage') ?? false;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'curriculum_id' => ['nullable', 'integer', Rule::exists('curriculums', 'id')],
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
