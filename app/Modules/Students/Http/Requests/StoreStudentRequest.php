<?php

namespace App\Modules\Students\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentRequest extends FormRequest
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
            'nis' => ['nullable', 'string', 'max:30', Rule::unique('students', 'nis')],
            'nisn' => ['required', 'string', 'max:20', Rule::unique('students', 'nisn')],
            'name' => ['required', 'string', 'max:150'],
            'gender' => ['required', 'string', Rule::in(['L', 'P'])],
            'classroom_id' => ['required', 'integer', Rule::exists('classrooms', 'id')],
            'birth_place' => ['nullable', 'string', 'max:100'],
            'birth_date' => ['nullable', 'date'],
            'religion' => ['nullable', 'string', 'max:30'],
            'family_status' => ['nullable', 'string', 'max:40'],
            'birth_order' => ['nullable', 'integer', 'min:1', 'max:25'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'origin_school' => ['nullable', 'string', 'max:150'],
            'accepted_date' => ['nullable', 'date'],
            'accepted_grade' => ['nullable', 'string', 'max:20'],
            'father_name' => ['nullable', 'string', 'max:120'],
            'mother_name' => ['nullable', 'string', 'max:120'],
            'father_job' => ['nullable', 'string', 'max:80'],
            'mother_job' => ['nullable', 'string', 'max:80'],
            'parent_address' => ['nullable', 'string', 'max:255'],
            'guardian_name' => ['nullable', 'string', 'max:120'],
            'guardian_job' => ['nullable', 'string', 'max:80'],
            'guardian_address' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nis.unique' => 'NIS sudah terdaftar pada santri lain.',
            'nisn.required' => 'NISN santri wajib diisi.',
            'nisn.unique' => 'NISN sudah terdaftar pada santri lain.',
            'name.required' => 'Nama lengkap santri wajib diisi.',
            'gender.in' => 'Jenis kelamin harus L atau P.',
            'classroom_id.required' => 'Rombel penempatan wajib dipilih.',
            'birth_order.min' => 'Urutan anak ke minimal bernilai 1.',
        ];
    }
}
