<?php

namespace App\Modules\Academic\Actions;

use App\Modules\Academic\Models\Curriculum;
use App\Modules\Academic\Models\SubjectGroup;

class SaveSubjectGroupAction
{
    /**
     * Tambah atau perbarui kelompok mata pelajaran yang dapat dikustomisasi.
     *
     * @param  array{curriculum_id?: int, name: string, sort_order: int}  $data
     */
    public function execute(array $data, ?SubjectGroup $group = null): SubjectGroup
    {
        if ($group === null) {
            if (! isset($data['curriculum_id'])) {
                $data['curriculum_id'] = Curriculum::ensureDefaultExists()->id;
            }

            return SubjectGroup::query()->create($data);
        }

        $group->update($data);

        return $group;
    }
}
