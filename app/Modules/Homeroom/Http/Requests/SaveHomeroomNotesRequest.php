<?php

namespace App\Modules\Homeroom\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveHomeroomNotesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('homeroom.notes.edit') ?? false;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'classroom_id' => ['required', 'integer', Rule::exists('classrooms', 'id')],
            'notes' => ['nullable', 'array'],
            'notes.*' => ['nullable', 'string', 'max:2000'],
            'promotion_statuses' => ['nullable', 'array'],
            'promotion_statuses.*' => ['nullable', 'string', Rule::in(['auto', 'promoted', 'retained'])],
        ];
    }
}
