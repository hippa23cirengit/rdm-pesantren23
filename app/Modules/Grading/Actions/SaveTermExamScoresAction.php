<?php

namespace App\Modules\Grading\Actions;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Models\TermExamScore;
use App\Modules\Students\Models\StudentEnrollment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaveTermExamScoresAction
{
    public function __construct(private readonly CalculateFinalGradeAction $calculator) {}

    /**
     * Simpan nilai PTS dan PAS/SAS untuk santri dalam rombel dan hitung ulang nilai akhir.
     *
     * @param  array<int|string, int|string|null>  $ptsScores
     * @param  array<int|string, int|string|null>  $pasScores
     */
    public function execute(
        TeachingAssignment $assignment,
        array $ptsScores,
        array $pasScores,
        ?int $bulkPas = null,
    ): void {
        if ($assignment->status === 'submitted') {
            throw ValidationException::withMessages([
                'status' => 'Nilai sudah dikirim dan dikunci. Buka kunci terlebih dahulu untuk mengubah nilai.',
            ]);
        }

        $studentIds = StudentEnrollment::query()
            ->where('academic_period_id', $assignment->academic_period_id)
            ->where('classroom_id', $assignment->classroom_id)
            ->where('is_active', true)
            ->pluck('student_id')
            ->all();

        DB::transaction(function () use ($assignment, $studentIds, $ptsScores, $pasScores, $bulkPas): void {
            foreach ($studentIds as $studentId) {
                $existing = TermExamScore::query()
                    ->where('teaching_assignment_id', $assignment->id)
                    ->where('student_id', $studentId)
                    ->first();

                $rawPts = array_key_exists($studentId, $ptsScores) ? $ptsScores[$studentId] : $existing?->pts_score;
                $rawPas = $bulkPas ?? (array_key_exists($studentId, $pasScores) ? $pasScores[$studentId] : $existing?->pas_score);

                $pts = ($rawPts === null || $rawPts === '') ? null : (int) $rawPts;
                $pas = ($rawPas === null || $rawPas === '') ? null : (int) $rawPas;

                TermExamScore::query()->updateOrCreate(
                    [
                        'teaching_assignment_id' => $assignment->id,
                        'student_id' => $studentId,
                    ],
                    [
                        'pts_score' => $pts,
                        'pas_score' => $pas,
                    ],
                );
            }

            $this->calculator->execute($assignment);
        });
    }
}
