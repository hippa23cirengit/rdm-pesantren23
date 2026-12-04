<?php

namespace App\Modules\Academic\Actions;

use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Homeroom\Models\StudentAchievement;
use App\Modules\Homeroom\Models\StudentAttendance;
use App\Modules\Homeroom\Models\StudentHomeroomNote;
use App\Modules\Homeroom\Models\StudentPersonality;
use App\Modules\Students\Models\StudentEnrollment;
use App\Modules\Students\Models\StudentTransfer;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DeleteClassroomAction
{
    public function __construct(
        private readonly SyncPeriodAcademicRolesAction $syncRoles,
    ) {}

    /**
     * Hapus rombel jika benar-benar belum memiliki santri, penugasan mapel, atau riwayat akademik.
     */
    public function execute(Classroom $classroom): void
    {
        $hasRelatedData = StudentEnrollment::query()->where('classroom_id', $classroom->id)->exists()
            || TeachingAssignment::query()->where('classroom_id', $classroom->id)->exists()
            || StudentTransfer::query()->where('from_classroom_id', $classroom->id)->orWhere('to_classroom_id', $classroom->id)->exists()
            || StudentAttendance::query()->where('classroom_id', $classroom->id)->exists()
            || StudentPersonality::query()->where('classroom_id', $classroom->id)->exists()
            || StudentAchievement::query()->where('classroom_id', $classroom->id)->exists()
            || StudentHomeroomNote::query()->where('classroom_id', $classroom->id)->exists();

        if ($hasRelatedData) {
            throw ValidationException::withMessages([
                'classroom' => "Rombel {$classroom->name} tidak dapat dihapus karena masih memiliki data santri, penugasan mapel, atau riwayat akademik.",
            ]);
        }

        DB::transaction(function () use ($classroom): void {
            $period = $classroom->period;
            $previousTeacherId = $classroom->homeroom_teacher_id !== null ? (int) $classroom->homeroom_teacher_id : null;

            $classroom->delete();

            if ($period !== null) {
                $affected = $previousTeacherId !== null ? [$previousTeacherId] : [];
                $this->syncRoles->execute($period, $affected);
            }
        });
    }
}
