<?php

namespace App\Modules\Academic\Actions;

use App\Models\User;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\AccessControl\Models\Role;

class SyncPeriodAcademicRolesAction
{
    /**
     * Sinkronkan peran wali kelas dan guru pengampu sesuai periode akademik aktif.
     *
     * @param  list<int>  $extraAffectedUserIds
     */
    public function execute(AcademicPeriod $period, array $extraAffectedUserIds = []): void
    {
        $affectedIds = $extraAffectedUserIds;

        $walasRole = Role::query()->where('slug', 'wali_kelas')->first();
        if ($walasRole !== null) {
            $previousWalasIds = $walasRole->users()->pluck('users.id')->map(static fn ($id): int => (int) $id)->all();

            $activeWalasIds = User::query()
                ->whereIn(
                    'id',
                    Classroom::query()
                        ->where('academic_period_id', $period->id)
                        ->whereNotNull('homeroom_teacher_id')
                        ->select('homeroom_teacher_id'),
                )
                ->pluck('id')
                ->map(static fn ($id): int => (int) $id)
                ->all();

            $walasRole->users()->sync($activeWalasIds);
            $affectedIds = array_merge($affectedIds, $previousWalasIds, $activeWalasIds);
        }

        $guruRole = Role::query()->where('slug', 'guru_mapel')->first();
        if ($guruRole !== null) {
            $previousTeacherIds = $guruRole->users()->pluck('users.id')->map(static fn ($id): int => (int) $id)->all();

            $activeTeacherIds = User::query()
                ->whereIn(
                    'id',
                    TeachingAssignment::query()
                        ->where('academic_period_id', $period->id)
                        ->whereNotNull('teacher_id')
                        ->select('teacher_id'),
                )
                ->pluck('id')
                ->map(static fn ($id): int => (int) $id)
                ->all();

            $guruRole->users()->sync($activeTeacherIds);
            $affectedIds = array_merge($affectedIds, $previousTeacherIds, $activeTeacherIds);
        }

        foreach (array_unique($affectedIds) as $userId) {
            User::query()->find($userId)?->flushPermissionCache();
        }
    }
}
