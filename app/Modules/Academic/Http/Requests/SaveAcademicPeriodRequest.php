<?php

namespace App\Modules\Academic\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveAcademicPeriodRequest extends FormRequest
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
            'academic_year' => ['required', 'string', 'max:20'],
            'semester' => ['required', 'string', Rule::in(['ganjil', 'genap'])],
            'default_weight_nh' => ['required', 'integer', 'min:0', 'max:100'],
            'default_weight_pts' => ['required', 'integer', 'min:0', 'max:100'],
            'default_weight_pas' => ['required', 'integer', 'min:0', 'max:100'],
            'min_attendance_percent' => ['required', 'integer', 'min:0', 'max:100'],
            'max_unfinished_subjects' => ['required', 'integer', 'min:0', 'max:30'],
            'min_attitude_score' => ['required', 'integer', 'min:0', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'academic_year.required' => 'Tahun pelajaran wajib diisi.',
            'semester.in' => 'Semester harus ganjil atau genap.',
        ];
    }
}
