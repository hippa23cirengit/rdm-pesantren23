<?php

namespace App\Modules\Grading\Http\Requests;

use App\Modules\Academic\Models\TeachingAssignment;
use Illuminate\Foundation\Http\FormRequest;

class StoreSumatifAssessmentRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:120'],
            'default_score' => ['nullable', 'integer', 'min:0', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul penilaian sumatif wajib diisi.',
        ];
    }
}
