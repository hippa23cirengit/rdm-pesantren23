<?php

namespace App\Modules\Academic\Actions;

use App\Modules\Academic\Models\Subject;
use App\Modules\Academic\Models\TeachingAssignment;
use Illuminate\Validation\ValidationException;

class DeleteSubjectAction
{
    /**
     * Hapus mata pelajaran jika belum digunakan pada penugasan guru atau penilaian di periode mana pun.
     */
    public function execute(Subject $subject): void
    {
        if (TeachingAssignment::query()->where('subject_id', $subject->id)->exists()) {
            throw ValidationException::withMessages([
                'subject' => "Mata pelajaran {$subject->name} tidak dapat dihapus karena sudah digunakan pada penugasan guru atau nilai.",
            ]);
        }

        $subject->delete();
    }
}
