<?php

namespace App\Modules\Academic\Actions;

use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaveClassroomHomeroomsAction
{
    public function __construct(
        private readonly SyncPeriodAcademicRolesAction $syncRoles,
    ) {}

    /**
     * Perbarui seluruh penugasan wali kelas dan kurikulum rombel pada periode aktif serta sinkronkan izinnya.
     *
     * @param  array<int|string, int|string|null>  $homeroomsByClassroomId
     * @param  array<int|string, int|string|null>  $curriculumsByClassroomId
     */
    public function execute(
        AcademicPeriod $period,
        array $homeroomsByClassroomId,
        array $curriculumsByClassroomId = [],
    ): void {
        DB::transaction(function () use ($period, $homeroomsByClassroomId, $curriculumsByClassroomId): void {
            $assignedTeacherIds = [];

            foreach ($homeroomsByClassroomId as $classroomId => $teacherId) {
                $normalizedTeacherId = $teacherId !== null && $teacherId !== '' ? (int) $teacherId : null;
                $updates = ['homeroom_teacher_id' => $normalizedTeacherId];

                $rawCurriculum = $curriculumsByClassroomId[$classroomId] ?? null;
                $classroom = Classroom::query()
                    ->where('id', (int) $classroomId)
                    ->where('academic_period_id', $period->id)
                    ->first();

                if ($classroom === null) {
                    continue;
                }

                if ($rawCurriculum !== null && $rawCurriculum !== '') {
                    $targetCurriculumId = (int) $rawCurriculum;
                    if ($targetCurriculumId !== (int) $classroom->curriculum_id && $classroom->teachingAssignments()->exists()) {
                        throw ValidationException::withMessages([
                            'curriculums' => "Kurikulum rombel {$classroom->name} tidak dapat diubah karena sudah memiliki penugasan guru atau nilai.",
                        ]);
                    }

                    $updates['curriculum_id'] = $targetCurriculumId;
                }

                $classroom->update($updates);

                if ($normalizedTeacherId !== null) {
                    $assignedTeacherIds[] = $normalizedTeacherId;
                }
            }

            $this->syncRoles->execute($period, $assignedTeacherIds);
        });
    }
}
