<?php

namespace App\Modules\Academic\Actions;

use App\Models\User;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\AccessControl\Models\Role;
use Illuminate\Support\Facades\DB;

class SaveTeachingAssignmentsAction
{
    /**
     * Simpan penugasan guru pengampu untuk setiap mapel pada rombel tertentu.
     *
     * @param  array<int|string, int|string|null>  $teachersBySubjectId
     */
    public function execute(Classroom $classroom, array $teachersBySubjectId): void
    {
        DB::transaction(function () use ($classroom, $teachersBySubjectId): void {
            $guruRole = Role::query()->where('slug', 'guru_mapel')->first();

            foreach ($teachersBySubjectId as $subjectId => $teacherId) {
                $normalizedTeacherId = $teacherId !== null && $teacherId !== '' ? (int) $teacherId : null;

                TeachingAssignment::query()->updateOrCreate(
                    [
                        'classroom_id' => $classroom->id,
                        'subject_id' => (int) $subjectId,
                    ],
                    [
                        'academic_period_id' => $classroom->academic_period_id,
                        'teacher_id' => $normalizedTeacherId,
                    ],
                );

                if ($normalizedTeacherId !== null && $guruRole !== null) {
                    $teacher = User::query()->find($normalizedTeacherId);
                    if ($teacher !== null) {
                        $teacher->roles()->syncWithoutDetaching([$guruRole->id]);
                        $teacher->flushPermissionCache();
                    }
                }
            }
        });
    }
}
