<?php

namespace App\Modules\Homeroom\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnrollExtracurricularStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('homeroom.extracurricular.manage') ?? false;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'student_id' => ['required_without:student_ids', 'nullable', 'integer', Rule::exists('students', 'id')],
            'student_ids' => ['required_without:student_id', 'nullable', 'array', 'min:1'],
            'student_ids.*' => ['integer', Rule::exists('students', 'id')],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'student_id.required_without' => 'Pilih minimal satu santri untuk didaftarkan.',
            'student_ids.required_without' => 'Pilih minimal satu santri untuk didaftarkan.',
            'student_ids.min' => 'Pilih minimal satu santri untuk didaftarkan.',
        ];
    }
}
