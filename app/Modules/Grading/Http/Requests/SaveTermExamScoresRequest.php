<?php

namespace App\Modules\Grading\Http\Requests;

use App\Modules\Academic\Models\TeachingAssignment;
use Illuminate\Foundation\Http\FormRequest;

class SaveTermExamScoresRequest extends FormRequest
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
            'bulk_pas' => ['nullable', 'integer', 'min:0', 'max:100'],
            'pts' => ['nullable', 'array'],
            'pts.*' => ['nullable', 'integer', 'min:0', 'max:100'],
            'pas' => ['nullable', 'array'],
            'pas.*' => ['nullable', 'integer', 'min:0', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'pts.*.min' => 'Nilai PTS minimal 0.',
            'pts.*.max' => 'Nilai PTS maksimal 100.',
            'pas.*.min' => 'Nilai PAS / SAS minimal 0.',
            'pas.*.max' => 'Nilai PAS / SAS maksimal 100.',
        ];
    }
}
