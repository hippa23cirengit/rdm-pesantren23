<?php

namespace App\Modules\Academic\Actions;

use App\Models\User;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\Curriculum;
use App\Modules\AccessControl\Models\Role;
use Illuminate\Support\Facades\DB;

class SaveClassroomAction
{
    /**
     * Tambah rombel baru pada periode aktif dan sinkronkan izin wali kelas jika dipilih.
     *
     * @param  array{curriculum_id?: ?int, grade_level: string, name: string, homeroom_teacher_id?: ?int}  $data
     */
    public function execute(AcademicPeriod $period, array $data): Classroom
    {
        return DB::transaction(function () use ($period, $data): Classroom {
            $classroom = Classroom::query()->create([
                'academic_period_id' => $period->id,
                'curriculum_id' => $data['curriculum_id'] ?? Curriculum::ensureDefaultExists()->id,
                'grade_level' => $data['grade_level'],
                'name' => $data['name'],
                'homeroom_teacher_id' => $data['homeroom_teacher_id'] ?? null,
            ]);

            if ($classroom->homeroom_teacher_id !== null) {
                $role = Role::query()->where('slug', 'wali_kelas')->first();
                $teacher = User::query()->find($classroom->homeroom_teacher_id);
                if ($role !== null && $teacher !== null) {
                    $teacher->roles()->syncWithoutDetaching([$role->id]);
                    $teacher->flushPermissionCache();
                }
            }

            return $classroom;
        });
    }
}
