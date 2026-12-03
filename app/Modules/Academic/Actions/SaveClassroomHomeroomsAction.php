<?php

namespace App\Modules\Academic\Actions;

use App\Models\User;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\AccessControl\Models\Role;
use Illuminate\Support\Facades\DB;

class SaveClassroomHomeroomsAction
{
    /**
     * Perbarui seluruh penugasan wali kelas pada periode aktif dan sinkronkan izinnya.
     *
     * @param  array<int|string, int|string|null>  $homeroomsByClassroomId
     */
    public function execute(AcademicPeriod $period, array $homeroomsByClassroomId): void
    {
        DB::transaction(function () use ($period, $homeroomsByClassroomId): void {
            $assignedTeacherIds = [];

            foreach ($homeroomsByClassroomId as $classroomId => $teacherId) {
                $normalizedTeacherId = $teacherId !== null && $teacherId !== '' ? (int) $teacherId : null;

                Classroom::query()
                    ->where('id', (int) $classroomId)
                    ->where('academic_period_id', $period->id)
                    ->update(['homeroom_teacher_id' => $normalizedTeacherId]);

                if ($normalizedTeacherId !== null) {
                    $assignedTeacherIds[] = $normalizedTeacherId;
                }
            }

            $walasRole = Role::query()->where('slug', 'wali_kelas')->first();
            if ($walasRole === null) {
                return;
            }

            $allHomeroomTeacherIds = Classroom::query()
                ->where('academic_period_id', $period->id)
                ->whereNotNull('homeroom_teacher_id')
                ->pluck('homeroom_teacher_id')
                ->map(static fn ($id): int => (int) $id)
                ->unique()
                ->values()
                ->all();

            $walasRole->users()->sync($allHomeroomTeacherIds);

            foreach (array_unique(array_merge($assignedTeacherIds, $allHomeroomTeacherIds)) as $uid) {
                User::query()->find($uid)?->flushPermissionCache();
            }
        });
    }
}
