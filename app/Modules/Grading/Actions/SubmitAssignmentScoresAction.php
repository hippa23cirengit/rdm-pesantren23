<?php

namespace App\Modules\Grading\Actions;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Models\FinalGrade;
use App\Modules\Students\Models\StudentEnrollment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SubmitAssignmentScoresAction
{
    public function __construct(private readonly CalculateFinalGradeAction $calculator) {}

    /**
     * Validasi kelengkapan komponen berbobot, hitung ulang, dan kirim nilai agar terkunci di rapor.
     */
    public function execute(TeachingAssignment $assignment): TeachingAssignment
    {
        return DB::transaction(function () use ($assignment): TeachingAssignment {
            $this->calculator->execute($assignment);
            $this->ensureWeightedComponentsComplete($assignment);

            $assignment->update([
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);

            return $assignment;
        });
    }

    private function ensureWeightedComponentsComplete(TeachingAssignment $assignment): void
    {
        $studentIds = StudentEnrollment::query()
            ->where('academic_period_id', $assignment->academic_period_id)
            ->where('classroom_id', $assignment->classroom_id)
            ->where('is_active', true)
            ->whereHas('student', static fn ($q) => $q->where('status', 'active'))
            ->pluck('student_id')
            ->all();

        if ($studentIds === []) {
            return;
        }

        $gradesByStudent = FinalGrade::query()
            ->where('teaching_assignment_id', $assignment->id)
            ->whereIn('student_id', $studentIds)
            ->get()
            ->keyBy('student_id');

        $incompleteCount = 0;
        $missingLabels = [];

        foreach ($studentIds as $studentId) {
            $grade = $gradesByStudent->get($studentId);
            $studentIncomplete = false;

            if ($assignment->weight_nh > 0 && $grade?->rph === null) {
                $missingLabels['Sumatif/Harian'] = true;
                $studentIncomplete = true;
            }
            if ($assignment->weight_pts > 0 && $grade?->pts === null) {
                $missingLabels['PTS'] = true;
                $studentIncomplete = true;
            }
            if ($assignment->weight_pas > 0 && $grade?->pas === null) {
                $missingLabels['PAS/SAS'] = true;
                $studentIncomplete = true;
            }

            if ($studentIncomplete) {
                $incompleteCount++;
            }
        }

        if ($incompleteCount > 0) {
            $components = implode(', ', array_keys($missingLabels));

            throw ValidationException::withMessages([
                'status' => "Nilai belum dapat dikirim karena komponen berbobot ({$components}) masih kosong pada {$incompleteCount} santri. Lengkapi nilainya atau atur bobot komponen tersebut ke 0.",
            ]);
        }
    }
}
