<?php

namespace App\Modules\Academic\Actions;

use App\Modules\Academic\Models\SubjectGroup;
use Illuminate\Validation\ValidationException;

class DeleteSubjectGroupAction
{
    /**
     * Hapus kelompok mata pelajaran jika tidak memiliki mata pelajaran terkait.
     */
    public function execute(SubjectGroup $group): void
    {
        if ($group->subjects()->exists()) {
            throw ValidationException::withMessages([
                'group' => 'Kelompok tidak dapat dihapus karena masih digunakan oleh mata pelajaran.',
            ]);
        }

        $group->delete();
    }
}
