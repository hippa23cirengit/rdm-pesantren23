<?php

namespace App\Modules\Academic\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ActivateSelectedAcademicPeriodRequest extends FormRequest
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
            'academic_year' => ['required', 'string', Rule::exists('academic_periods', 'academic_year')],
            'semester' => ['required', Rule::in(['ganjil', 'genap'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'academic_year.required' => 'Tahun pelajaran wajib dipilih.',
            'academic_year.exists' => 'Tahun pelajaran belum terdaftar di Master Tahun Pelajaran.',
            'semester.required' => 'Semester wajib dipilih.',
        ];
    }
}
