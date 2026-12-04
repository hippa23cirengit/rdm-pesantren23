<?php

namespace App\Modules\Homeroom\Actions;

use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Homeroom\Models\Extracurricular;
use App\Modules\Homeroom\Models\StudentExtracurricular;
use App\Modules\Students\Models\Student;
use Illuminate\Support\Facades\DB;

class EnrollExtracurricularStudentAction
{
    /**
     * Daftarkan satu santri sebagai peserta ekstrakurikuler pada periode aktif.
     */
    public function execute(AcademicPeriod $period, Extracurricular $extracurricular, Student $student): StudentExtracurricular
    {
        return StudentExtracurricular::query()->firstOrCreate(
            [
                'academic_period_id' => $period->id,
                'extracurricular_id' => $extracurricular->id,
                'student_id' => $student->id,
            ],
            [
                'score' => 85,
                'predicate' => 'Baik',
            ],
        );
    }

    /**
     * Daftarkan banyak santri sekaligus ke ekstrakurikuler pada periode aktif dalam satu transaksi.
     *
     * @param  list<int>  $studentIds
     */
    public function executeMany(AcademicPeriod $period, Extracurricular $extracurricular, array $studentIds): int
    {
        $uniqueIds = array_values(array_unique(array_map('intval', $studentIds)));
        if ($uniqueIds === []) {
            return 0;
        }

        return DB::transaction(function () use ($period, $extracurricular, $uniqueIds): int {
            $enrolledCount = 0;

            foreach ($uniqueIds as $studentId) {
                $record = StudentExtracurricular::query()->firstOrCreate(
                    [
                        'academic_period_id' => $period->id,
                        'extracurricular_id' => $extracurricular->id,
                        'student_id' => $studentId,
                    ],
                    [
                        'score' => 85,
                        'predicate' => 'Baik',
                    ],
                );

                if ($record->wasRecentlyCreated) {
                    $enrolledCount++;
                }
            }

            return $enrolledCount;
        });
    }
}
