<?php

namespace App\Modules\Grading\Actions;

use App\Modules\Academic\Models\TeachingAssignment;
use Illuminate\Support\Facades\DB;

class SubmitAssignmentScoresAction
{
    public function __construct(private readonly CalculateFinalGradeAction $calculator) {}

    /**
     * Hitung ulang dan kirim nilai agar terkunci dan terbaca oleh Wali Kelas serta Rapor.
     */
    public function execute(TeachingAssignment $assignment): TeachingAssignment
    {
        return DB::transaction(function () use ($assignment): TeachingAssignment {
            $this->calculator->execute($assignment);

            $assignment->update([
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);

            return $assignment;
        });
    }
}
