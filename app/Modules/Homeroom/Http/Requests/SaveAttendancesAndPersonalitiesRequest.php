<?php

namespace App\Modules\Homeroom\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveAttendancesAndPersonalitiesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('homeroom.attendance.manage') ?? false;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'classroom_id' => ['required', 'integer', Rule::exists('classrooms', 'id')],
            'attendances' => ['nullable', 'array'],
            'attendances.*.sick' => ['nullable', 'integer', 'min:0', 'max:200'],
            'attendances.*.permission' => ['nullable', 'integer', 'min:0', 'max:200'],
            'attendances.*.absent' => ['nullable', 'integer', 'min:0', 'max:200'],
            'personalities' => ['nullable', 'array'],
            'personalities.*.ibadah' => ['nullable', 'integer', 'min:0', 'max:100'],
            'personalities.*.akhlaq' => ['nullable', 'integer', 'min:0', 'max:100'],
            'personalities.*.kerajinan' => ['nullable', 'integer', 'min:0', 'max:100'],
            'personalities.*.kedisiplinan' => ['nullable', 'integer', 'min:0', 'max:100'],
            'personalities.*.kerapihan' => ['nullable', 'integer', 'min:0', 'max:100'],
            'personalities.*.kebersihan' => ['nullable', 'integer', 'min:0', 'max:100'],
        ];
    }
}
