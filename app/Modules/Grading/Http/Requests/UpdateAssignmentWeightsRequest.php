<?php

namespace App\Modules\Grading\Http\Requests;

use App\Modules\Academic\Models\TeachingAssignment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateAssignmentWeightsRequest extends FormRequest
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
            'weekly_hours' => ['required', 'integer', 'min:1', 'max:20'],
            'weight_nh' => ['required', 'integer', 'min:0', 'max:100'],
            'weight_pts' => ['required', 'integer', 'min:0', 'max:100'],
            'weight_pas' => ['required', 'integer', 'min:0', 'max:100'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $total = $this->integer('weight_nh') + $this->integer('weight_pts') + $this->integer('weight_pas');
            if ($total <= 0) {
                $validator->errors()->add('weight_nh', 'Total rasio bobot nilai harus lebih dari 0.');
            }
        });
    }
}
