<?php

namespace App\Modules\Academic\Actions;

use App\Modules\Academic\Models\Subject;

class SaveSubjectAction
{
    /**
     * Tambah atau perbarui data mata pelajaran dan KKM-nya.
     *
     * @param  array{subject_group_id: int, code: string, name: string, grade_level: string, kkm: int}  $data
     */
    public function execute(array $data, ?Subject $subject = null): Subject
    {
        if ($subject === null) {
            return Subject::query()->create($data);
        }

        $subject->update($data);

        return $subject;
    }
}
