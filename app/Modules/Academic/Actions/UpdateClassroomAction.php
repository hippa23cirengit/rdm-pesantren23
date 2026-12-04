<?php

namespace App\Modules\Academic\Actions;

use App\Modules\Academic\Models\Classroom;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UpdateClassroomAction
{
    public function __construct(
        private readonly SyncPeriodAcademicRolesAction $syncRoles,
    ) {}

    /**
     * Perbarui nama, tingkat, kurikulum, dan wali kelas rombel dengan proteksi integritas data.
     *
     * @param  array{curriculum_id: int|string, grade_level: string, name: string, homeroom_teacher_id?: int|string|null}  $data
     */
    public function execute(Classroom $classroom, array $data): Classroom
    {
        $targetCurriculumId = (int) $data['curriculum_id'];
        $targetGradeLevel = (string) $data['grade_level'];
        $hasAssignments = $classroom->teachingAssignments()->exists();

        if ($hasAssignments && ($targetCurriculumId !== (int) $classroom->curriculum_id || $targetGradeLevel !== $classroom->grade_level)) {
            throw ValidationException::withMessages([
                'classroom' => "Tingkat atau kurikulum rombel {$classroom->name} tidak dapat diubah karena sudah memiliki penugasan guru atau nilai.",
            ]);
        }

        return DB::transaction(function () use ($classroom, $data, $targetCurriculumId, $targetGradeLevel): Classroom {
            $previousTeacherId = $classroom->homeroom_teacher_id !== null ? (int) $classroom->homeroom_teacher_id : null;
            $nextTeacherId = isset($data['homeroom_teacher_id']) && $data['homeroom_teacher_id'] !== ''
                ? (int) $data['homeroom_teacher_id']
                : null;

            $classroom->update([
                'curriculum_id' => $targetCurriculumId,
                'grade_level' => $targetGradeLevel,
                'name' => trim($data['name']),
                'homeroom_teacher_id' => $nextTeacherId,
            ]);

            $period = $classroom->period;
            if ($period !== null) {
                $affected = array_values(array_filter([$previousTeacherId, $nextTeacherId]));
                $this->syncRoles->execute($period, $affected);
            }

            return $classroom->fresh() ?? $classroom;
        });
    }
}
