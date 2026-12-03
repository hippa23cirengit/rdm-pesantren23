<?php

namespace App\Modules\Grading\Actions;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Models\SumatifScore;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaveSumatifScoresAction
{
    public function __construct(private readonly CalculateFinalGradeAction $calculator) {}

    /**
     * Simpan seluruh nilai sumatif per kolom dan hitung ulang RPH serta nilai akhir rapor.
     *
     * @param  array<int|string, array<int|string, int|string|null>>  $scoresByAssessmentAndStudent
     */
    public function execute(TeachingAssignment $assignment, array $scoresByAssessmentAndStudent): void
    {
        if ($assignment->status === 'submitted') {
            throw ValidationException::withMessages([
                'status' => 'Nilai sudah dikirim dan dikunci. Buka kunci terlebih dahulu untuk mengubah nilai.',
            ]);
        }

        $validAssessmentIds = $assignment->sumatifAssessments()->pluck('id')->all();

        DB::transaction(function () use ($assignment, $validAssessmentIds, $scoresByAssessmentAndStudent): void {
            foreach ($scoresByAssessmentAndStudent as $assessmentId => $studentScores) {
                $assessmentIdInt = (int) $assessmentId;
                if (! in_array($assessmentIdInt, $validAssessmentIds, true) || ! is_array($studentScores)) {
                    continue;
                }

                foreach ($studentScores as $studentId => $score) {
                    $normalized = ($score === null || $score === '') ? null : (int) $score;

                    SumatifScore::query()->updateOrCreate(
                        [
                            'sumatif_assessment_id' => $assessmentIdInt,
                            'student_id' => (int) $studentId,
                        ],
                        [
                            'score' => $normalized,
                        ],
                    );
                }
            }

            $this->calculator->execute($assignment);
        });
    }
}
