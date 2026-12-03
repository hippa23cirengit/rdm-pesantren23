<?php

namespace App\Modules\Students\Actions;

use App\Modules\Academic\Models\Classroom;
use App\Modules\Students\Models\Student;
use App\Modules\Students\Models\StudentEnrollment;
use App\Modules\Students\Models\StudentMutation;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PromoteStudentsAction
{
    /**
     * Proses kenaikan kelas massal atau kelulusan santri kelas akhir ke arsip alumni.
     *
     * @param  list<int>  $studentIds
     */
    public function execute(Classroom $sourceClassroom, array $studentIds, string $targetDestination): int
    {
        if ($targetDestination !== 'ALUMNI') {
            $targetClassroom = Classroom::query()->find((int) $targetDestination);
            if ($targetClassroom === null) {
                throw ValidationException::withMessages([
                    'target_destination' => 'Rombel tujuan tidak ditemukan.',
                ]);
            }

            if ($targetClassroom->id === $sourceClassroom->id) {
                throw ValidationException::withMessages([
                    'target_destination' => 'Rombel tujuan harus berbeda dari rombel asal.',
                ]);
            }

            return DB::transaction(function () use ($sourceClassroom, $targetClassroom, $studentIds): int {
                $count = 0;

                foreach ($studentIds as $studentId) {
                    if ($targetClassroom->academic_period_id !== $sourceClassroom->academic_period_id) {
                        StudentEnrollment::query()
                            ->where('academic_period_id', $sourceClassroom->academic_period_id)
                            ->where('student_id', $studentId)
                            ->update(['is_active' => false]);
                    }

                    StudentEnrollment::query()->updateOrCreate(
                        [
                            'academic_period_id' => $targetClassroom->academic_period_id,
                            'student_id' => $studentId,
                        ],
                        [
                            'classroom_id' => $targetClassroom->id,
                            'is_active' => true,
                        ],
                    );

                    $count++;
                }

                return $count;
            });
        }

        return DB::transaction(function () use ($sourceClassroom, $studentIds): int {
            $students = Student::query()
                ->whereIn('id', $studentIds)
                ->where('status', 'active')
                ->get();

            foreach ($students as $student) {
                $student->update(['status' => 'graduated']);

                StudentEnrollment::query()
                    ->where('student_id', $student->id)
                    ->where('is_active', true)
                    ->update(['is_active' => false]);

                StudentMutation::query()->create([
                    'student_id' => $student->id,
                    'academic_period_id' => $sourceClassroom->academic_period_id,
                    'last_classroom_name' => $sourceClassroom->name,
                    'category' => 'graduated',
                    'mutation_date' => now()->toDateString(),
                    'reason' => 'Lulus dan masuk ke arsip alumni',
                ]);
            }

            return $students->count();
        });
    }
}
