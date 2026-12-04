<?php

namespace App\Modules\Academic\Http\Requests;

use App\Shared\Rules\NotLockedSuperAdmin;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveTeachingAssignmentsRequest extends FormRequest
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
            'classroom_id' => ['required', 'integer', Rule::exists('classrooms', 'id')],
            'teachers' => ['nullable', 'array'],
            'teachers.*' => ['nullable', 'integer', Rule::exists('users', 'id'), new NotLockedSuperAdmin('guru pengampu')],
        ];
    }
}
