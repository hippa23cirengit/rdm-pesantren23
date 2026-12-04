<?php

namespace App\Modules\Academic\Actions;

use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\Subject;
use App\Modules\Academic\Models\TeachingAssignment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaveTeachingAssignmentsAction
{
    public function __construct(
        private readonly SyncPeriodAcademicRolesAction $syncRoles,
    ) {}

    /**
     * Simpan penugasan guru pengampu untuk setiap mapel pada rombel tertentu.
     *
     * @param  array<int|string, int|string|null>  $teachersBySubjectId
     */
    public function execute(Classroom $classroom, array $teachersBySubjectId): void
    {
        $subjectIds = array_map('intval', array_keys($teachersBySubjectId));
        $subjectsById = $subjectIds === []
            ? collect()
            : Subject::query()->with('gradeLevels')->whereIn('id', $subjectIds)->get()->keyBy('id');

        foreach ($subjectIds as $subjectId) {
            $subject = $subjectsById->get($subjectId);
            if ($subject === null
                || (int) $subject->curriculum_id !== (int) $classroom->curriculum_id
                || ! $subject->supportsGradeLevel($classroom->grade_level)) {
                $subjectName = $subject?->name ?? "#{$subjectId}";

                throw ValidationException::withMessages([
                    'teachers' => "Mata pelajaran {$subjectName} tidak sesuai dengan tingkat atau kurikulum rombel {$classroom->name}.",
                ]);
            }
        }

        $classroom->loadMissing('period:id,default_weight_nh,default_weight_pts,default_weight_pas');
        $period = $classroom->period;

        DB::transaction(function () use ($classroom, $period, $teachersBySubjectId): void {
            $affectedTeacherIds = [];

            foreach ($teachersBySubjectId as $subjectId => $teacherId) {
                $normalizedTeacherId = $teacherId !== null && $teacherId !== '' ? (int) $teacherId : null;
                $existing = TeachingAssignment::query()
                    ->where('classroom_id', $classroom->id)
                    ->where('subject_id', (int) $subjectId)
                    ->first();

                if ($existing?->teacher_id !== null) {
                    $affectedTeacherIds[] = (int) $existing->teacher_id;
                }

                if ($existing !== null) {
                    $existing->update([
                        'academic_period_id' => $classroom->academic_period_id,
                        'teacher_id' => $normalizedTeacherId,
                    ]);
                } else {
                    TeachingAssignment::query()->create([
                        'academic_period_id' => $classroom->academic_period_id,
                        'classroom_id' => $classroom->id,
                        'subject_id' => (int) $subjectId,
                        'teacher_id' => $normalizedTeacherId,
                        'weight_nh' => $period?->default_weight_nh ?? 70,
                        'weight_pts' => $period?->default_weight_pts ?? 0,
                        'weight_pas' => $period?->default_weight_pas ?? 30,
                    ]);
                }

                if ($normalizedTeacherId !== null) {
                    $affectedTeacherIds[] = $normalizedTeacherId;
                }
            }

            if ($period !== null) {
                $this->syncRoles->execute($period, $affectedTeacherIds);
            }
        });
    }
}
