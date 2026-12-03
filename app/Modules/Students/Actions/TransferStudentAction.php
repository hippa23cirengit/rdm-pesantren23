<?php

namespace App\Modules\Students\Actions;

use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Students\Models\Student;
use App\Modules\Students\Models\StudentEnrollment;
use App\Modules\Students\Models\StudentTransfer;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransferStudentAction
{
    /**
     * Pindahkan santri antar rombel dalam periode aktif dan catat riwayat perpindahannya.
     */
    public function execute(
        AcademicPeriod $period,
        Student $student,
        Classroom $toClassroom,
        string $transferDate,
        ?string $reason = null,
    ): StudentTransfer {
        $enrollment = StudentEnrollment::query()
            ->where('academic_period_id', $period->id)
            ->where('student_id', $student->id)
            ->where('is_active', true)
            ->first();

        if ($enrollment === null) {
            throw ValidationException::withMessages([
                'student_id' => 'Santri belum memiliki penempatan rombel aktif pada periode berjalan.',
            ]);
        }

        if ($enrollment->classroom_id === $toClassroom->id) {
            throw ValidationException::withMessages([
                'to_classroom_id' => 'Rombel tujuan harus berbeda dari rombel santri saat ini.',
            ]);
        }

        return DB::transaction(function () use ($period, $student, $enrollment, $toClassroom, $transferDate, $reason): StudentTransfer {
            $fromClassroomId = $enrollment->classroom_id;

            $enrollment->update([
                'classroom_id' => $toClassroom->id,
            ]);

            return StudentTransfer::query()->create([
                'academic_period_id' => $period->id,
                'student_id' => $student->id,
                'from_classroom_id' => $fromClassroomId,
                'to_classroom_id' => $toClassroom->id,
                'transfer_date' => $transferDate,
                'reason' => $reason,
            ]);
        });
    }
}
