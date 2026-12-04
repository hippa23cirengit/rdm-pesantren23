<?php

namespace App\Modules\Academic\Actions;

use App\Modules\Academic\Models\Curriculum;
use App\Modules\Academic\Models\Subject;
use App\Modules\Academic\Models\SubjectGroup;
use Illuminate\Validation\ValidationException;

class SaveSubjectAction
{
    /**
     * Tambah atau perbarui data mata pelajaran dan KKM-nya.
     *
     * @param  array{curriculum_id?: int, subject_group_id: int, code: string, name: string, grade_level: string, kkm: int}  $data
     */
    public function execute(array $data, ?Subject $subject = null): Subject
    {
        if (! isset($data['curriculum_id'])) {
            $data['curriculum_id'] = (int) (SubjectGroup::query()
                ->whereKey($data['subject_group_id'])
                ->value('curriculum_id') ?? Curriculum::ensureDefaultExists()->id);
        }

        if ($subject === null) {
            return Subject::query()->create($data);
        }

        $changesScope = $data['grade_level'] !== $subject->grade_level
            || (int) $data['curriculum_id'] !== (int) $subject->curriculum_id;

        if ($changesScope && $subject->teachingAssignments()->exists()) {
            throw ValidationException::withMessages([
                'grade_level' => 'Tingkat atau kurikulum mata pelajaran tidak dapat diubah karena sudah digunakan pada penugasan mengajar.',
            ]);
        }

        $subject->update($data);

        return $subject;
    }
}
