<?php

namespace App\Modules\Academic\Actions;

use App\Modules\Academic\Models\SchoolProfile;

class UpdateSchoolProfileAction
{
    /**
     * Simpan atau perbarui profil madrasah.
     *
     * @param  array{name: string, nsm?: ?string, npsn?: ?string, mudir?: ?string, mudir_nip?: ?string, curriculum_head?: ?string, address?: ?string, phone?: ?string}  $data
     */
    public function execute(array $data): SchoolProfile
    {
        $profile = SchoolProfile::query()->first();

        if ($profile === null) {
            return SchoolProfile::query()->create($data);
        }

        $profile->update($data);

        return $profile;
    }
}
