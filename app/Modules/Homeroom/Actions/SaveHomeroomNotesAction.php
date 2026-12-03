<?php

namespace App\Modules\Homeroom\Actions;

use App\Modules\Academic\Models\Classroom;
use App\Modules\Homeroom\Models\StudentHomeroomNote;
use App\Modules\Students\Models\StudentEnrollment;
use Illuminate\Support\Facades\DB;

class SaveHomeroomNotesAction
{
    /**
     * Simpan catatan pembinaan wali kelas dan status kenaikan untuk seluruh santri rombel.
     *
     * @param  array<int|string, ?string>  $notes
     * @param  array<int|string, string>  $promotionStatuses
     */
    public function execute(Classroom $classroom, array $notes, array $promotionStatuses = []): void
    {
        $validStudentIds = StudentEnrollment::query()
            ->where('academic_period_id', $classroom->academic_period_id)
            ->where('classroom_id', $classroom->id)
            ->where('is_active', true)
            ->pluck('student_id')
            ->all();

        DB::transaction(function () use ($classroom, $validStudentIds, $notes, $promotionStatuses): void {
            foreach ($validStudentIds as $studentId) {
                $existing = StudentHomeroomNote::query()
                    ->where('academic_period_id', $classroom->academic_period_id)
                    ->where('student_id', $studentId)
                    ->first();

                StudentHomeroomNote::query()->updateOrCreate(
                    [
                        'academic_period_id' => $classroom->academic_period_id,
                        'student_id' => $studentId,
                    ],
                    [
                        'classroom_id' => $classroom->id,
                        'note' => array_key_exists($studentId, $notes) ? $notes[$studentId] : $existing?->note,
                        'promotion_status' => $promotionStatuses[$studentId] ?? $existing?->promotion_status ?? 'auto',
                    ],
                );
            }
        });
    }
}
