<?php

namespace App\Modules\Grading\Actions;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Models\SumatifAssessment;
use App\Modules\Grading\Models\SumatifScore;
use App\Modules\Students\Models\StudentEnrollment;
use App\Shared\Support\XlsxWorkbook;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ImportSumatifScoresAction
{
    public function __construct(private readonly CalculateFinalGradeAction $calculator) {}

    /**
     * Impor nilai harian/sumatif dari template Excel dan hitung ulang RPH serta HPA.
     */
    public function execute(TeachingAssignment $assignment, string $filePath, ?string $extension): int
    {
        if ($assignment->status === 'submitted') {
            throw ValidationException::withMessages([
                'status' => 'Nilai sudah dikirim dan dikunci. Buka kunci terlebih dahulu untuk mengimpor nilai.',
            ]);
        }

        $rows = XlsxWorkbook::readRows($filePath, $extension);
        $headerIdx = XlsxWorkbook::detectHeaderRowIndex($rows, ['NISN', 'Nama Santri']);

        if ($headerIdx === null) {
            throw ValidationException::withMessages([
                'excel_file' => 'Header template sumatif tidak dikenali. Gunakan template hasil ekspor halaman ini.',
            ]);
        }

        $headers = $rows[$headerIdx];
        $scoreHeaders = array_slice($headers, 4);
        $scoreTitles = array_values(array_filter(
            array_map(static fn (string $title): string => trim($title), $scoreHeaders),
            static fn (string $title): bool => $title !== '',
        ));

        if ($scoreTitles === []) {
            throw ValidationException::withMessages([
                'excel_file' => 'Tidak ditemukan kolom nilai sumatif setelah kolom L/P.',
            ]);
        }

        $enrollments = StudentEnrollment::query()
            ->where('academic_period_id', $assignment->academic_period_id)
            ->where('classroom_id', $assignment->classroom_id)
            ->where('is_active', true)
            ->with('student:id,nis,nisn')
            ->get();

        $studentIdByNisn = [];
        $studentIdByNis = [];
        foreach ($enrollments as $enrollment) {
            if ($enrollment->student !== null) {
                $nisn = trim((string) ($enrollment->student->nisn ?? ''));
                if ($nisn !== '') {
                    $studentIdByNisn[$nisn] = $enrollment->student_id;
                }

                $nis = trim((string) ($enrollment->student->nis ?? ''));
                if ($nis !== '') {
                    $studentIdByNis[$nis] = $enrollment->student_id;
                }
            }
        }

        $dataRows = array_slice($rows, $headerIdx + 1);

        return DB::transaction(function () use ($assignment, $scoreHeaders, $studentIdByNisn, $studentIdByNis, $dataRows, $headerIdx): int {
            $existingAssessments = $assignment->sumatifAssessments()->get()->keyBy('title');
            $nextSort = ((int) $existingAssessments->max('sort_order')) + 1;
            $columnAssessmentIds = [];

            foreach ($scoreHeaders as $offset => $rawTitle) {
                $title = trim($rawTitle);
                if ($title === '') {
                    continue;
                }

                $assessment = $existingAssessments->get($title);
                if ($assessment === null) {
                    $assessment = SumatifAssessment::query()->create([
                        'teaching_assignment_id' => $assignment->id,
                        'title' => $title,
                        'sort_order' => $nextSort++,
                    ]);
                    $existingAssessments->put($title, $assessment);
                }

                $columnAssessmentIds[$offset + 4] = $assessment->id;
            }

            $updatedStudents = 0;

            foreach ($dataRows as $rowOffset => $row) {
                $rowNumber = $headerIdx + $rowOffset + 2;
                $nis = trim((string) ($row[0] ?? ''));
                $nisn = trim((string) ($row[1] ?? ''));
                $studentId = ($nisn !== '' && isset($studentIdByNisn[$nisn]))
                    ? $studentIdByNisn[$nisn]
                    : (($nis !== '' && isset($studentIdByNis[$nis])) ? $studentIdByNis[$nis] : null);

                if ($studentId === null) {
                    continue;
                }

                foreach ($columnAssessmentIds as $colIdx => $assessmentId) {
                    $rawScore = trim((string) ($row[$colIdx] ?? ''));
                    if ($rawScore === '') {
                        continue;
                    }

                    if (! is_numeric($rawScore) || (int) round((float) $rawScore) < 0 || (int) round((float) $rawScore) > 100) {
                        throw ValidationException::withMessages([
                            'excel_file' => "Baris {$rowNumber}: Nilai '{$rawScore}' harus antara 0 dan 100.",
                        ]);
                    }

                    SumatifScore::query()->updateOrCreate(
                        [
                            'sumatif_assessment_id' => $assessmentId,
                            'student_id' => $studentId,
                        ],
                        [
                            'score' => (int) round((float) $rawScore),
                        ],
                    );
                }

                $updatedStudents++;
            }

            $this->calculator->execute($assignment);

            return $updatedStudents;
        });
    }
}
