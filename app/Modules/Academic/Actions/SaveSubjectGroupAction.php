<?php

namespace App\Modules\Academic\Actions;

use App\Modules\Academic\Models\SubjectGroup;

class SaveSubjectGroupAction
{
    /**
     * Tambah atau perbarui kelompok mata pelajaran yang dapat dikustomisasi.
     *
     * @param  array{name: string, sort_order: int}  $data
     */
    public function execute(array $data, ?SubjectGroup $group = null): SubjectGroup
    {
        if ($group === null) {
            return SubjectGroup::query()->create($data);
        }

        $group->update($data);

        return $group;
    }
}
