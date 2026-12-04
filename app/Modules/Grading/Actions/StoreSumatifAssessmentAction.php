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
     * Tambah TP/LM penilaian harian/sumatif beserta ringkasan materi, batas ketercapaian, dan nilai per santri.
     *
     * @param  array<int|string, int|string|null>  $scoresByStudent
     */
    public function execute(
        TeachingAssignment $assignment,
        ?string $title = null,
        ?int $defaultScore = null,
        ?int $tpNumber = null,
        ?string $materialSummary = null,
        ?int $thresholdScore = null,
        array $scoresByStudent = [],
    ): SumatifAssessment {
        if ($assignment->status === 'submitted') {
            throw ValidationException::withMessages([
                'status' => 'Nilai sudah dikirim dan dikunci. Tidak dapat menambah kolom penilaian baru.',
            ]);
        }

        $assignment->loadMissing(['subject.gradeLevels', 'classroom:id,grade_level']);
        $defaultKkm = $assignment->subject?->kkmForGrade($assignment->classroom?->grade_level) ?? 75;

        return DB::transaction(function () use (
            $assignment,
            $title,
            $defaultScore,
            $tpNumber,
            $materialSummary,
            $thresholdScore,
            $scoresByStudent,
            $defaultKkm,
        ): SumatifAssessment {
            $nextOrder = $tpNumber ?? (((int) $assignment->sumatifAssessments()->max('sort_order')) + 1);
            $resolvedTitle = trim((string) $title);
            if ($resolvedTitle === '') {
                $resolvedTitle = 'TP '.$nextOrder;
            }

            $trimmedSummary = $materialSummary !== null ? trim($materialSummary) : null;

            $assessment = SumatifAssessment::query()->create([
                'teaching_assignment_id' => $assignment->id,
                'title' => $resolvedTitle,
                'material_summary' => $trimmedSummary !== '' ? $trimmedSummary : null,
                'threshold_score' => $thresholdScore ?? $defaultKkm,
                'sort_order' => $nextOrder,
            ]);

            $studentIds = StudentEnrollment::query()
                ->where('academic_period_id', $assignment->academic_period_id)
                ->where('classroom_id', $assignment->classroom_id)
                ->where('is_active', true)
                ->pluck('student_id')
                ->map(static fn ($id): int => (int) $id)
                ->all();

            $hasSavedAnyScore = false;

            foreach ($studentIds as $studentId) {
                $rawScore = $scoresByStudent[$studentId] ?? $scoresByStudent[(string) $studentId] ?? null;
                $resolvedScore = ($rawScore !== null && $rawScore !== '')
                    ? (int) $rawScore
                    : $defaultScore;

                if ($resolvedScore === null) {
                    continue;
                }

                SumatifScore::query()->create([
                    'sumatif_assessment_id' => $assessment->id,
                    'student_id' => $studentId,
                    'score' => $resolvedScore,
                ]);
                $hasSavedAnyScore = true;
            }

            if ($hasSavedAnyScore) {
                $this->calculator->execute($assignment);
            }

            return $assessment;
        });
    }
}
