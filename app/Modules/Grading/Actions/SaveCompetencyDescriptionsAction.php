<?php

namespace App\Modules\Grading\Actions;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Models\FinalGrade;
use App\Modules\Grading\Models\SumatifScore;
use App\Modules\Grading\Support\CompetencyNarrativeBuilder;
use App\Modules\Students\Models\StudentEnrollment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaveCompetencyDescriptionsAction
{
    public function __construct(private readonly CalculateFinalGradeAction $calculator) {}

    /**
     * Simpan teks Capaian Kompetensi kustom per santri atau reset kembali ke otomatis RDM.
     *
     * @param  array<int|string, string|null>  $descriptions
     */
    public function execute(
        TeachingAssignment $assignment,
        array $descriptions = [],
        bool $resetAll = false,
    ): void {
        if ($assignment->status === 'submitted') {
            throw ValidationException::withMessages([
                'status' => 'Nilai sudah dikirim dan dikunci. Buka kunci terlebih dahulu untuk mengubah capaian kompetensi.',
            ]);
        }

        if ($resetAll) {
            DB::transaction(function () use ($assignment): void {
                FinalGrade::query()
                    ->where('teaching_assignment_id', $assignment->id)
                    ->update(['is_competency_customized' => false]);

                $this->calculator->execute($assignment);
            });

            return;
        }

        $assignment->loadMissing(['subject.gradeLevels', 'classroom:id,grade_level']);
        $kkm = $assignment->subject?->kkmForGrade($assignment->classroom?->grade_level) ?? 75;
        $subjectName = $assignment->subject?->name ?? 'Mata Pelajaran';

        $studentIds = StudentEnrollment::query()
            ->where('academic_period_id', $assignment->academic_period_id)
            ->where('classroom_id', $assignment->classroom_id)
            ->where('is_active', true)
            ->pluck('student_id')
            ->all();

        if ($studentIds === []) {
            return;
        }

        $assessments = $assignment->sumatifAssessments()->get();
        $assessmentIds = $assessments->pluck('id')->all();

        $dailyScoresByStudent = $assessmentIds === []
            ? collect()
            : SumatifScore::query()
                ->whereIn('sumatif_assessment_id', $assessmentIds)
                ->whereIn('student_id', $studentIds)
                ->get()
                ->groupBy('student_id');

        $existingGradesByStudent = FinalGrade::query()
            ->where('teaching_assignment_id', $assignment->id)
            ->whereIn('student_id', $studentIds)
            ->get()
            ->keyBy('student_id');

        DB::transaction(function () use (
            $assignment,
            $studentIds,
            $descriptions,
            $assessments,
            $dailyScoresByStudent,
            $existingGradesByStudent,
            $subjectName,
            $kkm,
        ): void {
            foreach ($studentIds as $studentId) {
                if (! array_key_exists($studentId, $descriptions)) {
                    continue;
                }

                $submitted = trim((string) ($descriptions[$studentId] ?? ''));
                $existing = $existingGradesByStudent->get($studentId);
                $studentSumatif = $dailyScoresByStudent
                    ->get($studentId, collect())
                    ->keyBy('sumatif_assessment_id');

                $autoText = CompetencyNarrativeBuilder::build(
                    subjectName: $subjectName,
                    score: $existing?->hpa !== null ? (int) $existing->hpa : null,
                    kkm: $kkm,
                    assessments: $assessments,
                    studentSumatif: $studentSumatif,
                );

                $isCustom = $submitted !== '' && $submitted !== $autoText;
                $resolvedText = $isCustom ? $submitted : ($autoText !== '' ? $autoText : null);

                FinalGrade::query()->updateOrCreate(
                    [
                        'teaching_assignment_id' => $assignment->id,
                        'student_id' => $studentId,
                    ],
                    [
                        'competency_description' => $resolvedText,
                        'is_competency_customized' => $isCustom,
                    ],
                );
            }
        });
    }
}
