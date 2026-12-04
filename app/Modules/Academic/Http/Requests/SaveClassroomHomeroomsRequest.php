<?php

namespace App\Modules\Academic\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveClassroomHomeroomsRequest extends FormRequest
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
            'homerooms' => ['required', 'array'],
            'homerooms.*' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'curriculums' => ['nullable', 'array'],
            'curriculums.*' => ['nullable', 'integer', Rule::exists('curriculums', 'id')],
        ];
    }
}
