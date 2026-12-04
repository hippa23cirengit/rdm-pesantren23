<?php

namespace App\Modules\Academic\Http\Requests;

use App\Modules\Academic\Models\Curriculum;
use App\Modules\Academic\Models\Subject;
use App\Modules\Academic\Models\SubjectGroup;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveSubjectRequest extends FormRequest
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
        $subject = $this->route('subject');
        $subjectId = $subject instanceof Subject ? $subject->id : null;
        $curriculumId = $this->integer('curriculum_id');

        if ($curriculumId <= 0 && $this->filled('subject_group_id')) {
            $curriculumId = (int) (SubjectGroup::query()
                ->whereKey($this->integer('subject_group_id'))
                ->value('curriculum_id') ?? 0);
        }

        if ($curriculumId <= 0) {
            $curriculumId = $subject instanceof Subject
                ? (int) $subject->curriculum_id
                : Curriculum::ensureDefaultExists()->id;
        }

        return [
            'curriculum_id' => ['nullable', 'integer', Rule::exists('curriculums', 'id')],
            'subject_group_id' => [
                'required',
                'integer',
                Rule::exists('subject_groups', 'id')->where('curriculum_id', $curriculumId),
            ],
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('subjects', 'code')
                    ->where('curriculum_id', $curriculumId)
                    ->ignore($subjectId),
            ],
            'name' => ['required', 'string', 'max:120'],
            'grade_level' => ['required', 'string', Rule::in(['VII', 'VIII', 'IX'])],
            'kkm' => ['required', 'integer', 'min:0', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'subject_group_id.required' => 'Kelompok mata pelajaran wajib dipilih.',
            'code.required' => 'Kode mata pelajaran wajib diisi.',
            'code.unique' => 'Kode mata pelajaran sudah terdaftar.',
            'name.required' => 'Nama mata pelajaran wajib diisi.',
            'grade_level.in' => 'Tingkat harus VII, VIII, atau IX.',
            'kkm.required' => 'Nilai KKM wajib diisi.',
        ];
    }
}
