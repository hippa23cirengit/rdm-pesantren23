<?php

namespace App\Modules\Grading\Actions;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Models\FinalGrade;
use App\Modules\Grading\Models\SumatifScore;
use App\Modules\Grading\Models\TermExamScore;
use App\Modules\Students\Models\StudentEnrollment;
use App\Shared\Support\TerbilangHelper;
use Illuminate\Support\Facades\DB;

class CalculateFinalGradeAction
{
    /**
     * Hitung RPH, HPA, predikat, dan status ketuntasan KKM untuk satu santri.
     *
     * @param  list<?int>  $dailyScores
     * @return array{rph: ?int, pts: ?int, pas: ?int, hpa: ?int, predicate: ?string, is_passed: bool}
     */
    public function computeStudentMetrics(
        array $dailyScores,
        ?int $ptsScore,
        ?int $pasScore,
        int $weightNh,
        int $weightPts,
        int $weightPas,
        int $kkm,
    ): array {
        $filledDaily = array_values(array_filter($dailyScores, static fn ($score): bool => $score !== null));

        $rph = match (count($filledDaily)) {
            0 => null,
            1 => (int) $filledDaily[0],
            default => (int) round(array_sum($filledDaily) / count($filledDaily)),
        };

        $activeWeight = 0;
        $weightedSum = 0;

        if ($rph !== null && $weightNh > 0) {
            $activeWeight += $weightNh;
            $weightedSum += $rph * $weightNh;
        }

        if ($ptsScore !== null && $weightPts > 0) {
            $activeWeight += $weightPts;
            $weightedSum += $ptsScore * $weightPts;
        }

        if ($pasScore !== null && $weightPas > 0) {
            $activeWeight += $weightPas;
            $weightedSum += $pasScore * $weightPas;
        }

        if ($activeWeight <= 0) {
            return [
                'rph' => $rph,
                'pts' => $ptsScore,
                'pas' => $pasScore,
                'hpa' => null,
                'predicate' => null,
                'is_passed' => false,
            ];
        }

        $hpa = (int) round($weightedSum / $activeWeight);

        return [
            'rph' => $rph,
            'pts' => $ptsScore,
            'pas' => $pasScore,
            'hpa' => $hpa,
            'predicate' => TerbilangHelper::mapelPredicate($hpa),
            'is_passed' => $hpa >= $kkm,
        ];
    }

    /**
     * Hitung ulang dan simpan nilai akhir rapor (FinalGrade) untuk santri pada penugasan mengajar.
     */
    public function execute(TeachingAssignment $assignment): void
    {
        $assignment->loadMissing(['subject.gradeLevels', 'classroom:id,grade_level']);
        $kkm = $assignment->subject?->kkmForGrade($assignment->classroom?->grade_level) ?? 75;

        $studentIds = StudentEnrollment::query()
            ->where('academic_period_id', $assignment->academic_period_id)
            ->where('classroom_id', $assignment->classroom_id)
            ->where('is_active', true)
            ->pluck('student_id')
            ->all();

        if ($studentIds === []) {
            return;
        }

        $assessmentIds = $assignment->sumatifAssessments()->pluck('id')->all();

        $dailyScoresByStudent = $assessmentIds === []
            ? collect()
            : SumatifScore::query()
                ->whereIn('sumatif_assessment_id', $assessmentIds)
                ->whereIn('student_id', $studentIds)
                ->get()
                ->groupBy('student_id');

        $termExamByStudent = TermExamScore::query()
            ->where('teaching_assignment_id', $assignment->id)
            ->whereIn('student_id', $studentIds)
            ->get()
            ->keyBy('student_id');

        DB::transaction(function () use ($assignment, $studentIds, $dailyScoresByStudent, $termExamByStudent, $kkm): void {
            foreach ($studentIds as $studentId) {
                $dailyScores = $dailyScoresByStudent
                    ->get($studentId, collect())
                    ->pluck('score')
                    ->map(static fn ($score): ?int => $score === null ? null : (int) $score)
                    ->values()
                    ->all();

                $termExam = $termExamByStudent->get($studentId);

                $metrics = $this->computeStudentMetrics(
                    dailyScores: $dailyScores,
                    ptsScore: $termExam?->pts_score !== null ? (int) $termExam->pts_score : null,
                    pasScore: $termExam?->pas_score !== null ? (int) $termExam->pas_score : null,
                    weightNh: (int) $assignment->weight_nh,
                    weightPts: (int) $assignment->weight_pts,
                    weightPas: (int) $assignment->weight_pas,
                    kkm: $kkm,
                );

                FinalGrade::query()->updateOrCreate(
                    [
                        'teaching_assignment_id' => $assignment->id,
                        'student_id' => $studentId,
                    ],
                    $metrics,
                );
            }
        });
    }
}
