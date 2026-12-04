<?php

namespace App\Modules\Academic\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransitionAcademicYearRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('academic.settings.manage') ?? false;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'academic_year' => ['required', 'string', 'max:20', 'regex:/^\d{4}\/\d{4}$/', Rule::exists('academic_periods', 'academic_year')],
            'confirm_academic_year' => ['required', 'string', 'same:academic_year'],
            'semester' => ['required', Rule::in(['ganjil', 'genap'])],
            'homerooms' => ['nullable', 'array'],
            'homerooms.*' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'curriculums' => ['nullable', 'array'],
            'curriculums.*' => ['nullable', 'integer', Rule::exists('curriculums', 'id')],
            'retained_student_ids' => ['nullable', 'array'],
            'retained_student_ids.*' => ['integer', Rule::exists('students', 'id')],
            'copy_assignments' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'academic_year.required' => 'Tahun pelajaran baru wajib dipilih.',
            'academic_year.exists' => 'Tahun pelajaran harus dipilih dari Master Tahun Pelajaran.',
            'academic_year.regex' => 'Format tahun pelajaran harus seperti 2026/2027.',
            'confirm_academic_year.required' => 'Ketik ulang tahun pelajaran tujuan pada kolom konfirmasi.',
            'confirm_academic_year.same' => 'Konfirmasi ketik ulang tahun pelajaran tidak cocok dengan Tahun Pelajaran Baru.',
        ];
    }
}
