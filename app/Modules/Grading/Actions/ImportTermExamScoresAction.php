<?php

namespace App\Modules\Grading\Actions;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Models\TermExamScore;
use App\Modules\Students\Models\StudentEnrollment;
use App\Shared\Support\XlsxWorkbook;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ImportTermExamScoresAction
{
    public function __construct(private readonly CalculateFinalGradeAction $calculator) {}

    /**
     * Impor nilai PTS dan PAS/SAS dari file Excel lalu hitung ulang nilai akhir.
     */
    public function execute(TeachingAssignment $assignment, string $filePath, ?string $extension): int
    {
        if ($assignment->status === 'submitted') {
            throw ValidationException::withMessages([
                'status' => 'Nilai sudah dikirim dan dikunci. Buka kunci terlebih dahulu untuk mengimpor nilai.',
            ]);
        }

        $rows = XlsxWorkbook::readRows($filePath, $extension);
        $headerIdx = XlsxWorkbook::detectHeaderRowIndex($rows, ['NIS', 'Nama Santri']);

        if ($headerIdx === null) {
            throw ValidationException::withMessages([
                'excel_file' => 'Header template ujian tidak dikenali. Gunakan template hasil ekspor halaman ini.',
            ]);
        }

        $enrollments = StudentEnrollment::query()
            ->where('academic_period_id', $assignment->academic_period_id)
            ->where('classroom_id', $assignment->classroom_id)
            ->where('is_active', true)
            ->with('student:id,nis')
            ->get();

        $studentIdByNis = [];
        foreach ($enrollments as $enrollment) {
            if ($enrollment->student !== null) {
                $studentIdByNis[trim($enrollment->student->nis)] = $enrollment->student_id;
            }
        }

        $dataRows = array_slice($rows, $headerIdx + 1);

        return DB::transaction(function () use ($assignment, $studentIdByNis, $dataRows, $headerIdx): int {
            $updated = 0;

            foreach ($dataRows as $offset => $row) {
                $rowNumber = $headerIdx + $offset + 2;
                $nis = trim((string) ($row[0] ?? ''));
                if ($nis === '' || ! isset($studentIdByNis[$nis])) {
                    continue;
                }

                $studentId = $studentIdByNis[$nis];
                $rawPts = trim((string) ($row[4] ?? ''));
                $rawPas = trim((string) ($row[5] ?? ''));

                $pts = self::parseScore($rawPts, $rowNumber, 'PTS');
                $pas = self::parseScore($rawPas, $rowNumber, 'PAS / SAS');

                $existing = TermExamScore::query()
                    ->where('teaching_assignment_id', $assignment->id)
                    ->where('student_id', $studentId)
                    ->first();

                TermExamScore::query()->updateOrCreate(
                    [
                        'teaching_assignment_id' => $assignment->id,
                        'student_id' => $studentId,
                    ],
                    [
                        'pts_score' => $pts ?? $existing?->pts_score,
                        'pas_score' => $pas ?? $existing?->pas_score,
                    ],
                );

                $updated++;
            }

            $this->calculator->execute($assignment);

            return $updated;
        });
    }

    private static function parseScore(string $raw, int $rowNumber, string $label): ?int
    {
        if ($raw === '') {
            return null;
        }

        if (! is_numeric($raw) || (int) round((float) $raw) < 0 || (int) round((float) $raw) > 100) {
            throw ValidationException::withMessages([
                'excel_file' => "Baris {$rowNumber}: Nilai {$label} '{$raw}' harus antara 0 dan 100.",
            ]);
        }

        return (int) round((float) $raw);
    }
}
