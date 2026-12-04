<?php

namespace App\Modules\Students\Actions;

use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Students\Models\Student;
use App\Modules\Students\Models\StudentEnrollment;
use App\Shared\Support\XlsxWorkbook;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ImportStudentsAction
{
    /**
     * Impor biodata lengkap santri beserta penempatan rombel pada periode aktif dari Excel.
     *
     * @return array{created: int, updated: int}
     */
    public function execute(AcademicPeriod $period, string $filePath, ?string $extension): array
    {
        $rows = XlsxWorkbook::readRows($filePath, $extension);
        $headerIdx = XlsxWorkbook::detectHeaderRowIndex($rows, ['NISN', 'Nama Lengkap Santri']);

        if ($headerIdx === null) {
            throw ValidationException::withMessages([
                'excel_file' => 'Header template tidak dikenali. Gunakan template Excel resmi Data Santri.',
            ]);
        }

        $classroomMap = Classroom::query()
            ->where('academic_period_id', $period->id)
            ->get()
            ->keyBy(static fn (Classroom $classroom): string => Str::lower(trim($classroom->name)));

        $dataRows = array_slice($rows, $headerIdx + 1);
        $parsedRows = [];

        foreach ($dataRows as $offset => $row) {
            $rowNumber = $headerIdx + $offset + 2;
            $nis = trim((string) ($row[0] ?? '')) ?: null;
            $nisn = trim((string) ($row[1] ?? ''));
            $name = trim((string) ($row[2] ?? ''));
            $genderRaw = Str::upper(trim((string) ($row[3] ?? '')));
            $classroomName = trim((string) ($row[4] ?? ''));

            if ($nis === null && $nisn === '' && $name === '') {
                continue;
            }

            if ($nisn === '' || $name === '') {
                throw ValidationException::withMessages([
                    'excel_file' => "Baris {$rowNumber}: NISN dan Nama Lengkap Santri wajib diisi.",
                ]);
            }

            $gender = match ($genderRaw) {
                'L', 'LAKI-LAKI', 'LK' => 'L',
                'P', 'PEREMPUAN', 'PR' => 'P',
                default => null,
            };

            if ($gender === null) {
                throw ValidationException::withMessages([
                    'excel_file' => "Baris {$rowNumber}: Jenis kelamin '{$genderRaw}' harus L atau P.",
                ]);
            }

            $classroom = $classroomMap->get(Str::lower($classroomName));
            if ($classroom === null) {
                throw ValidationException::withMessages([
                    'excel_file' => "Baris {$rowNumber}: Rombel '{$classroomName}' tidak ditemukan pada periode {$period->label()}.",
                ]);
            }

            $birthOrderRaw = trim((string) ($row[9] ?? ''));
            $birthOrder = is_numeric($birthOrderRaw) && (int) $birthOrderRaw > 0 ? (int) $birthOrderRaw : null;

            $parsedRows[] = [
                'classroom_id' => $classroom->id,
                'attributes' => [
                    'nis' => $nis,
                    'nisn' => $nisn,
                    'name' => $name,
                    'gender' => $gender,
                    'birth_place' => self::nullableText($row[5] ?? null),
                    'birth_date' => XlsxWorkbook::parseDateValue($row[6] ?? null),
                    'religion' => self::nullableText($row[7] ?? null) ?? 'Islam',
                    'family_status' => self::nullableText($row[8] ?? null),
                    'birth_order' => $birthOrder,
                    'phone' => self::nullableText($row[10] ?? null),
                    'address' => self::nullableText($row[11] ?? null),
                    'origin_school' => self::nullableText($row[12] ?? null),
                    'accepted_date' => XlsxWorkbook::parseDateValue($row[13] ?? null),
                    'accepted_grade' => self::nullableText($row[14] ?? null) ?? $classroom->grade_level,
                    'father_name' => self::nullableText($row[15] ?? null),
                    'father_job' => self::nullableText($row[16] ?? null),
                    'mother_name' => self::nullableText($row[17] ?? null),
                    'mother_job' => self::nullableText($row[18] ?? null),
                    'parent_address' => self::nullableText($row[19] ?? null),
                    'guardian_name' => self::nullableText($row[20] ?? null),
                    'guardian_job' => self::nullableText($row[21] ?? null),
                    'guardian_address' => self::nullableText($row[22] ?? null),
                    'status' => 'active',
                ],
            ];
        }

        if ($parsedRows === []) {
            throw ValidationException::withMessages([
                'excel_file' => 'Tidak ada baris data santri yang diisi di dalam file Excel.',
            ]);
        }

        return DB::transaction(function () use ($period, $parsedRows): array {
            $created = 0;
            $updated = 0;

            foreach ($parsedRows as $item) {
                $existing = Student::query()
                    ->where('nisn', $item['attributes']['nisn'])
                    ->when($item['attributes']['nis'] !== null, static fn ($q) => $q->orWhere('nis', $item['attributes']['nis']))
                    ->first();

                if ($existing === null) {
                    $student = Student::query()->create($item['attributes']);
                    $created++;
                } else {
                    $existing->update($item['attributes']);
                    $student = $existing;
                    $updated++;
                }

                StudentEnrollment::query()->updateOrCreate(
                    [
                        'academic_period_id' => $period->id,
                        'student_id' => $student->id,
                    ],
                    [
                        'classroom_id' => $item['classroom_id'],
                        'is_active' => true,
                    ],
                );
            }

            return ['created' => $created, 'updated' => $updated];
        });
    }

    private static function nullableText(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }
}
