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
            'tp_number' => ['nullable', 'integer', 'min:1', 'max:99'],
            'title' => ['required_without:tp_number', 'nullable', 'string', 'max:120'],
            'material_summary' => ['nullable', 'string', 'max:1000'],
            'threshold_score' => ['nullable', 'integer', 'min:1', 'max:98'],
            'default_score' => ['nullable', 'integer', 'min:0', 'max:100'],
            'scores' => ['nullable', 'array'],
            'scores.*' => ['nullable', 'integer', 'min:0', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tp_number.integer' => 'Nomor TP/LM harus berupa angka bulat.',
            'tp_number.min' => 'Nomor TP/LM minimal bernilai 1.',
            'title.required_without' => 'Judul penilaian sumatif atau nomor TP/LM wajib diisi.',
            'threshold_score.min' => 'Nilai batas ketercapaian minimal 1.',
            'threshold_score.max' => 'Nilai batas ketercapaian maksimal 98.',
            'scores.*.integer' => 'Nilai santri harus berupa angka bulat.',
            'scores.*.min' => 'Nilai santri minimal 0.',
            'scores.*.max' => 'Nilai santri maksimal 100.',
        ];
    }
}
