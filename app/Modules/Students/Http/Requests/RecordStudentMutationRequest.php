<?php

namespace App\Modules\Students\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RecordStudentMutationRequest extends FormRequest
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
            'student_id' => ['required', 'integer', Rule::exists('students', 'id')],
            'category' => ['required', 'string', Rule::in(['transferred', 'dropped', 'graduated'])],
            'mutation_date' => ['required', 'date'],
            'destination_school' => ['nullable', 'string', 'max:150'],
            'letter_number' => ['nullable', 'string', 'max:80'],
            'reason' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'student_id.required' => 'Santri wajib dipilih.',
            'category.in' => 'Kategori mutasi tidak valid.',
            'mutation_date.required' => 'Tanggal mutasi wajib diisi.',
        ];
    }
}
