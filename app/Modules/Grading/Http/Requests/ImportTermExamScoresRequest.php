<?php

namespace App\Modules\Grading\Http\Requests;

use App\Modules\Academic\Models\TeachingAssignment;
use Illuminate\Foundation\Http\FormRequest;

class ImportTermExamScoresRequest extends FormRequest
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
            'excel_file' => ['required', 'file', 'mimes:xlsx,csv,txt', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'excel_file.required' => 'Pilih file Excel nilai PTS/PAS terlebih dahulu.',
            'excel_file.mimes' => 'Format file harus .xlsx atau .csv.',
        ];
    }
}
