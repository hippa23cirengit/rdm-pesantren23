<?php

namespace App\Modules\Grading\Actions;

use App\Modules\Academic\Models\TeachingAssignment;

class UnlockAssignmentScoresAction
{
    /**
     * Buka kembali kunci nilai agar guru mapel dapat melakukan perbaikan.
     */
    public function execute(TeachingAssignment $assignment): TeachingAssignment
    {
        $assignment->update([
            'status' => 'draft',
            'submitted_at' => null,
        ]);

        return $assignment;
    }
}
