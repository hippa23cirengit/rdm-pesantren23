<?php

namespace App\Modules\Academic\Http\Requests;

use App\Modules\Academic\Models\Curriculum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveCurriculumRequest extends FormRequest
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
        $curriculum = $this->route('curriculum');
        $curriculumId = $curriculum instanceof Curriculum ? $curriculum->id : null;

        return [
            'code' => ['required', 'string', 'max:30', Rule::unique('curriculums', 'code')->ignore($curriculumId)],
            'name' => ['required', 'string', 'max:120', Rule::unique('curriculums', 'name')->ignore($curriculumId)],
            'is_default' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.required' => 'Kode kurikulum wajib diisi.',
            'code.unique' => 'Kode kurikulum sudah terdaftar.',
            'name.required' => 'Nama kurikulum wajib diisi.',
            'name.unique' => 'Nama kurikulum sudah terdaftar.',
        ];
    }
}
