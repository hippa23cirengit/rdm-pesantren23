<?php

namespace App\Modules\Grading\Actions;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Models\SumatifAssessment;
use App\Modules\Grading\Models\SumatifScore;
use App\Modules\Students\Models\StudentEnrollment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StoreSumatifAssessmentAction
{
    public function __construct(private readonly CalculateFinalGradeAction $calculator) {}

    /**
     * Tambah kolom penilaian harian/sumatif dan isi nilai awal opsional.
     */
    public function execute(TeachingAssignment $assignment, string $title, ?int $defaultScore = null): SumatifAssessment
    {
        if ($assignment->status === 'submitted') {
            throw ValidationException::withMessages([
                'status' => 'Nilai sudah dikirim dan dikunci. Tidak dapat menambah kolom penilaian baru.',
            ]);
        }

        return DB::transaction(function () use ($assignment, $title, $defaultScore): SumatifAssessment {
            $nextOrder = ((int) $assignment->sumatifAssessments()->max('sort_order')) + 1;

            $assessment = SumatifAssessment::query()->create([
                'teaching_assignment_id' => $assignment->id,
                'title' => $title,
                'sort_order' => $nextOrder,
            ]);

            if ($defaultScore !== null) {
                $studentIds = StudentEnrollment::query()
                    ->where('academic_period_id', $assignment->academic_period_id)
                    ->where('classroom_id', $assignment->classroom_id)
                    ->where('is_active', true)
                    ->pluck('student_id')
                    ->all();

                foreach ($studentIds as $studentId) {
                    SumatifScore::query()->create([
                        'sumatif_assessment_id' => $assessment->id,
                        'student_id' => $studentId,
                        'score' => $defaultScore,
                    ]);
                }

                $this->calculator->execute($assignment);
            }

            return $assessment;
        });
    }
}
