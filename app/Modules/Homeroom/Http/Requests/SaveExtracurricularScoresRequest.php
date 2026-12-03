<?php

namespace App\Modules\Homeroom\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveExtracurricularScoresRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('homeroom.extracurricular.manage') ?? false;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'records' => ['nullable', 'array'],
            'records.*.score' => ['nullable', 'integer', 'min:0', 'max:100'],
            'records.*.predicate' => ['nullable', 'string', 'max:40'],
            'records.*.note' => ['nullable', 'string', 'max:255'],
        ];
    }
}
