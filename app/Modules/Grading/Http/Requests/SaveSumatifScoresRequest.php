<?php

namespace App\Modules\Grading\Http\Requests;

use App\Modules\Academic\Models\TeachingAssignment;
use Illuminate\Foundation\Http\FormRequest;

class SaveSumatifScoresRequest extends FormRequest
{
    public function authorize(): bool
    {
        $assignment = $this->route('assignment');

        return $assignment instanceof TeachingAssignment
            && ($this->user()?->can('update', $assignment) ?? false);
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'scores' => ['nullable', 'array'],
            'scores.*' => ['nullable', 'array'],
            'scores.*.*' => ['nullable', 'integer', 'min:0', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'scores.*.*.integer' => 'Nilai harus berupa angka bulat antara 0 dan 100.',
            'scores.*.*.min' => 'Nilai minimal adalah 0.',
            'scores.*.*.max' => 'Nilai maksimal adalah 100.',
        ];
    }
}
