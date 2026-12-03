<?php

namespace App\Modules\Homeroom\Actions;

use App\Modules\Academic\Models\Classroom;
use App\Modules\Homeroom\Models\StudentAttendance;
use App\Modules\Homeroom\Models\StudentPersonality;
use App\Modules\Students\Models\StudentEnrollment;
use Illuminate\Support\Facades\DB;

class SaveAttendancesAndPersonalitiesAction
{
    /**
     * Simpan rekap absensi semester dan 6 aspek kepribadian seluruh santri dalam rombel.
     *
     * @param  array<int|string, array{sick?: int|string|null, permission?: int|string|null, absent?: int|string|null}>  $attendances
     * @param  array<int|string, array<string, int|string|null>>  $personalities
     */
    public function execute(Classroom $classroom, array $attendances, array $personalities): void
    {
        $validStudentIds = StudentEnrollment::query()
            ->where('academic_period_id', $classroom->academic_period_id)
            ->where('classroom_id', $classroom->id)
            ->where('is_active', true)
            ->pluck('student_id')
            ->all();

        DB::transaction(function () use ($classroom, $validStudentIds, $attendances, $personalities): void {
            foreach ($validStudentIds as $studentId) {
                if (isset($attendances[$studentId])) {
                    $att = $attendances[$studentId];
                    StudentAttendance::query()->updateOrCreate(
                        [
                            'academic_period_id' => $classroom->academic_period_id,
                            'student_id' => $studentId,
                        ],
                        [
                            'classroom_id' => $classroom->id,
                            'sick' => (int) ($att['sick'] ?? 0),
                            'permission' => (int) ($att['permission'] ?? 0),
                            'absent' => (int) ($att['absent'] ?? 0),
                        ],
                    );
                }

                if (isset($personalities[$studentId])) {
                    $pers = $personalities[$studentId];
                    StudentPersonality::query()->updateOrCreate(
                        [
                            'academic_period_id' => $classroom->academic_period_id,
                            'student_id' => $studentId,
                        ],
                        [
                            'classroom_id' => $classroom->id,
                            'ibadah' => (int) ($pers['ibadah'] ?? 80),
                            'akhlaq' => (int) ($pers['akhlaq'] ?? 80),
                            'kerajinan' => (int) ($pers['kerajinan'] ?? 80),
                            'kedisiplinan' => (int) ($pers['kedisiplinan'] ?? 80),
                            'kerapihan' => (int) ($pers['kerapihan'] ?? 80),
                            'kebersihan' => (int) ($pers['kebersihan'] ?? 80),
                        ],
                    );
                }
            }
        });
    }
}
