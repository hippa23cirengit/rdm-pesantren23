<?php

namespace App\Modules\Homeroom\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentAchievementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('homeroom.progress.view') ?? false;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'classroom_id' => ['required', 'integer', Rule::exists('classrooms', 'id')],
            'student_id' => ['required', 'integer', Rule::exists('students', 'id')],
            'type' => ['required', 'string', Rule::in(['Akademik', 'Non-Akademik'])],
            'title' => ['required', 'string', 'max:255'],
            'year' => ['required', 'string', 'max:10'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'student_id.required' => 'Santri wajib dipilih.',
            'title.required' => 'Keterangan prestasi wajib diisi.',
            'year.required' => 'Tahun prestasi wajib diisi.',
        ];
    }
}
