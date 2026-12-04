<?php

namespace App\Modules\Academic\Http\Requests;

use App\Modules\Academic\Models\Curriculum;
use App\Modules\Academic\Models\SubjectGroup;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveSubjectGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('academic.subjects.manage') ?? false;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $group = $this->route('subjectGroup');
        $groupId = $group instanceof SubjectGroup ? $group->id : null;
        $curriculumId = (int) ($this->input('curriculum_id')
            ?: ($group instanceof SubjectGroup ? $group->curriculum_id : 0)
            ?: Curriculum::ensureDefaultExists()->id);

        return [
            'curriculum_id' => ['nullable', 'integer', Rule::exists('curriculums', 'id')],
            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('subject_groups', 'name')
                    ->where('curriculum_id', $curriculumId)
                    ->ignore($groupId),
            ],
            'sort_order' => ['required', 'integer', 'min:1', 'max:999'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama kelompok wajib diisi.',
            'name.unique' => 'Nama kelompok sudah ada.',
            'sort_order.required' => 'Urutan tampil wajib diisi.',
        ];
    }
}
