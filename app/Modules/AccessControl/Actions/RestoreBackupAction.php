<?php

namespace App\Modules\AccessControl\Actions;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class RestoreBackupAction
{
    /**
     * Urutan tabel dari induk ke anak saat proses restore.
     *
     * @var list<string>
     */
    private const TABLES = [
        'school_profiles',
        'academic_periods',
        'subject_groups',
        'subjects',
        'classrooms',
        'teaching_assignments',
        'students',
        'student_enrollments',
        'student_transfers',
        'student_mutations',
        'sumatif_assessments',
        'sumatif_scores',
        'term_exam_scores',
        'final_grades',
        'extracurriculars',
        'student_extracurriculars',
        'student_attendances',
        'student_personalities',
        'student_achievements',
        'student_homeroom_notes',
    ];

    public function __construct(private readonly RecordActivityAction $activity) {}

    /**
     * Pulihkan data domain dari isi JSON file `.rdm`.
     */
    public function execute(string $jsonContent, ?User $actor = null): void
    {
        $decoded = json_decode($jsonContent, true);
        if (! is_array($decoded) || ($decoded['app'] ?? null) !== 'rdm-pesantren' || ! is_array($decoded['tables'] ?? null)) {
            throw ValidationException::withMessages([
                'backup_file' => 'Format file cadangan `.rdm` tidak valid.',
            ]);
        }

        $tablesData = $decoded['tables'];

        Schema::withoutForeignKeyConstraints(function () use ($tablesData): void {
            DB::transaction(function () use ($tablesData): void {
                foreach (array_reverse(self::TABLES) as $table) {
                    if (Schema::hasTable($table)) {
                        DB::table($table)->delete();
                    }
                }

                foreach (self::TABLES as $table) {
                    $rows = $tablesData[$table] ?? null;
                    if (! is_array($rows) || $rows === [] || ! Schema::hasTable($table)) {
                        continue;
                    }

                    $normalizedRows = array_map(static function (array $row): array {
                        foreach ($row as $key => $value) {
                            if (is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}/', $value) === 1) {
                                $row[$key] = str_replace('T', ' ', substr($value, 0, 19));
                            }
                        }

                        return $row;
                    }, $rows);

                    foreach (array_chunk($normalizedRows, 200) as $chunk) {
                        DB::table($table)->insert($chunk);
                    }
                }
            });
        });

        $this->activity->execute(
            $actor,
            $actor?->name ?? 'Sistem',
            'Proktor',
            'Memulihkan data dari file cadangan `.rdm`',
        );
    }
}
