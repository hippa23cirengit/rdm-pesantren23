<?php

namespace App\Modules\Academic\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePrintSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('academic.settings.manage') ?? false;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'report_place' => ['required', 'string', 'max:100'],
            'report_date' => ['nullable', 'date'],
            'top_rank_limit' => ['required', 'integer', 'min:1', 'max:50'],
            'watermark_text' => ['nullable', 'string', 'max:120'],
            'show_watermark' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'report_place.required' => 'Tempat cetak rapor wajib diisi.',
            'top_rank_limit.required' => 'Batas peringkat wajib diisi.',
        ];
    }
}
