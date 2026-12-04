<?php

namespace App\Modules\Academic\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SwitchAcademicSemesterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('academic.settings.manage') ?? false;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'semester' => ['required', Rule::in(['ganjil', 'genap'])],
        ];
    }
}
