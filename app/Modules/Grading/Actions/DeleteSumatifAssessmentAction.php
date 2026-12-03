<?php

namespace App\Modules\Grading\Actions;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Models\SumatifAssessment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DeleteSumatifAssessmentAction
{
    public function __construct(private readonly CalculateFinalGradeAction $calculator) {}

    /**
     * Hapus kolom penilaian sumatif dan hitung ulang rerata RPH & HPA.
     */
    public function execute(TeachingAssignment $assignment, SumatifAssessment $assessment): void
    {
        if ($assignment->status === 'submitted') {
            throw ValidationException::withMessages([
                'status' => 'Nilai sudah dikirim dan dikunci. Tidak dapat menghapus kolom penilaian.',
            ]);
        }

        if ($assessment->teaching_assignment_id !== $assignment->id) {
            throw ValidationException::withMessages([
                'assessment' => 'Kolom penilaian tidak sesuai dengan kelas mengajar ini.',
            ]);
        }

        DB::transaction(function () use ($assignment, $assessment): void {
            $assessment->delete();
            $this->calculator->execute($assignment);
        });
    }
}
