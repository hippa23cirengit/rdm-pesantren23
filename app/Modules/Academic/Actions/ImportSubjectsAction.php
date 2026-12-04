<?php

namespace App\Modules\Academic\Actions;

use App\Modules\Academic\Models\Curriculum;
use App\Modules\Academic\Models\Subject;
use App\Modules\Academic\Models\SubjectGroup;
use App\Shared\Support\XlsxWorkbook;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ImportSubjectsAction
{
    /**
     * Impor data mata pelajaran, kelompok mapel, tingkat, dan KKM dari Excel.
     *
     * @return array{created: int, updated: int}
     */
    public function execute(string $filePath, ?string $extension, ?int $curriculumId = null): array
    {
        $rows = XlsxWorkbook::readRows($filePath, $extension);
        $headerIdx = XlsxWorkbook::detectHeaderRowIndex($rows, ['Kode Mapel', 'Nama Mata Pelajaran']);

        if ($headerIdx === null) {
            throw ValidationException::withMessages([
                'excel_file' => 'Header template tidak dikenali. Gunakan template resmi Mata Pelajaran & KKM.',
            ]);
        }

        $dataRows = array_slice($rows, $headerIdx + 1);
        $parsedRows = [];

        foreach ($dataRows as $offset => $row) {
            $rowNumber = $headerIdx + $offset + 2;
            $code = trim((string) ($row[0] ?? ''));
            $name = trim((string) ($row[1] ?? ''));
            $groupName = trim((string) ($row[2] ?? ''));
            $gradeLevel = Str::upper(trim((string) ($row[3] ?? '')));
            $kkmRaw = trim((string) ($row[4] ?? '75'));

            if ($code === '' && $name === '' && $groupName === '') {
                continue;
            }

            if ($code === '' || $name === '' || $groupName === '') {
                throw ValidationException::withMessages([
                    'excel_file' => "Baris {$rowNumber}: Kode Mapel, Nama Mata Pelajaran, dan Kelompok Mapel wajib diisi.",
                ]);
            }

            if (! in_array($gradeLevel, ['VII', 'VIII', 'IX'], true)) {
                throw ValidationException::withMessages([
                    'excel_file' => "Baris {$rowNumber}: Tingkat '{$gradeLevel}' tidak valid (harus VII, VIII, atau IX).",
                ]);
            }

            if (! is_numeric($kkmRaw) || (int) $kkmRaw < 0 || (int) $kkmRaw > 100) {
                throw ValidationException::withMessages([
                    'excel_file' => "Baris {$rowNumber}: KKM harus berupa angka antara 0 dan 100.",
                ]);
            }

            $parsedRows[] = [
                'code' => $code,
                'name' => $name,
                'group_name' => $groupName,
                'grade_level' => $gradeLevel,
                'kkm' => (int) $kkmRaw,
            ];
        }

        if ($parsedRows === []) {
            throw ValidationException::withMessages([
                'excel_file' => 'Tidak ada data mata pelajaran di dalam file Excel.',
            ]);
        }

        $resolvedCurriculumId = $curriculumId ?? Curriculum::ensureDefaultExists()->id;

        return DB::transaction(function () use ($parsedRows, $resolvedCurriculumId): array {
            $created = 0;
            $updated = 0;
            $nextSort = ((int) SubjectGroup::query()
                ->where('curriculum_id', $resolvedCurriculumId)
                ->max('sort_order')) + 1;

            foreach ($parsedRows as $item) {
                $group = SubjectGroup::query()
                    ->where('curriculum_id', $resolvedCurriculumId)
                    ->whereRaw('LOWER(name) = ?', [Str::lower($item['group_name'])])
                    ->first();

                if ($group === null) {
                    $group = SubjectGroup::query()->create([
                        'curriculum_id' => $resolvedCurriculumId,
                        'name' => $item['group_name'],
                        'sort_order' => $nextSort++,
                    ]);
                }

                $existing = Subject::query()
                    ->where('curriculum_id', $resolvedCurriculumId)
                    ->where('code', $item['code'])
                    ->first();
                if ($existing === null) {
                    Subject::query()->create([
                        'curriculum_id' => $resolvedCurriculumId,
                        'subject_group_id' => $group->id,
                        'code' => $item['code'],
                        'name' => $item['name'],
                        'grade_level' => $item['grade_level'],
                        'kkm' => $item['kkm'],
                    ]);
                    $created++;
                } else {
                    $existing->update([
                        'subject_group_id' => $group->id,
                        'name' => $item['name'],
                        'grade_level' => $item['grade_level'],
                        'kkm' => $item['kkm'],
                    ]);
                    $updated++;
                }
            }

            return ['created' => $created, 'updated' => $updated];
        });
    }
}
