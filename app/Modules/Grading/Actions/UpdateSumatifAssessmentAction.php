<?php

namespace App\Modules\Grading\Actions;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Models\SumatifAssessment;
use App\Modules\Grading\Models\SumatifScore;
use App\Modules\Students\Models\StudentEnrollment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UpdateSumatifAssessmentAction
{
    public function __construct(private readonly CalculateFinalGradeAction $calculator) {}

    /**
     * Perbarui metadata TP/LM dan nilai seluruh santri pada satu kolom sumatif lalu hitung ulang nilai akhir.
     *
     * @param  array<int|string, int|string|null>  $scoresByStudent
     */
    public function execute(
        TeachingAssignment $assignment,
        SumatifAssessment $assessment,
        ?string $title = null,
        ?int $tpNumber = null,
        ?string $materialSummary = null,
        ?int $thresholdScore = null,
        array $scoresByStudent = [],
    ): SumatifAssessment {
        if ($assignment->status === 'submitted') {
            throw ValidationException::withMessages([
                'status' => 'Nilai sudah dikirim dan dikunci. Tidak dapat mengubah penilaian sumatif.',
            ]);
        }

        abort_unless((int) $assessment->teaching_assignment_id === (int) $assignment->id, 404);

        return DB::transaction(function () use (
            $assignment,
            $assessment,
            $title,
            $tpNumber,
            $materialSummary,
            $thresholdScore,
            $scoresByStudent,
        ): SumatifAssessment {
            $nextOrder = $tpNumber ?? (int) $assessment->sort_order;
            $resolvedTitle = trim((string) $title);
            if ($resolvedTitle === '') {
                $resolvedTitle = 'TP '.$nextOrder;
            }

            $trimmedSummary = $materialSummary !== null ? trim($materialSummary) : null;

            $assessment->update([
                'title' => $resolvedTitle,
                'material_summary' => $trimmedSummary !== '' ? $trimmedSummary : null,
                'threshold_score' => $thresholdScore ?? $assessment->threshold_score,
                'sort_order' => $nextOrder,
            ]);

            if ($scoresByStudent !== []) {
                $validStudentIds = StudentEnrollment::query()
                    ->where('academic_period_id', $assignment->academic_period_id)
                    ->where('classroom_id', $assignment->classroom_id)
                    ->where('is_active', true)
                    ->pluck('student_id')
                    ->map(static fn ($id): int => (int) $id)
                    ->all();

                foreach ($validStudentIds as $studentId) {
                    if (! array_key_exists($studentId, $scoresByStudent) && ! array_key_exists((string) $studentId, $scoresByStudent)) {
                        continue;
                    }

                    $rawScore = $scoresByStudent[$studentId] ?? $scoresByStudent[(string) $studentId] ?? null;
                    if ($rawScore === null || $rawScore === '') {
                        SumatifScore::query()
                            ->where('sumatif_assessment_id', $assessment->id)
                            ->where('student_id', $studentId)
                            ->delete();

                        continue;
                    }

                    SumatifScore::query()->updateOrCreate(
                        [
                            'sumatif_assessment_id' => $assessment->id,
                            'student_id' => $studentId,
                        ],
                        [
                            'score' => (int) $rawScore,
                        ],
                    );
                }
            }

            $this->calculator->execute($assignment);

            return $assessment->fresh() ?? $assessment;
        });
    }
}
