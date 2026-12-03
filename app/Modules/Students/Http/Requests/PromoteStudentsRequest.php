<?php

namespace App\Modules\Students\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PromoteStudentsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('students.records.manage') ?? false;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'source_classroom_id' => ['required', 'integer', Rule::exists('classrooms', 'id')],
            'target_destination' => ['required', 'string', 'max:40'],
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => ['required', 'integer', Rule::exists('students', 'id')],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'source_classroom_id.required' => 'Rombel asal wajib dipilih.',
            'target_destination.required' => 'Tujuan kenaikan atau kelulusan wajib dipilih.',
            'student_ids.required' => 'Pilih minimal satu santri untuk diproses.',
            'student_ids.min' => 'Pilih minimal satu santri untuk diproses.',
        ];
    }
}
