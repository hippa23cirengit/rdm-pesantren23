<?php

namespace App\Modules\Students\Actions;

use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Grading\Models\FinalGrade;
use App\Modules\Grading\Models\SumatifScore;
use App\Modules\Grading\Models\TermExamScore;
use App\Modules\Homeroom\Models\StudentAchievement;
use App\Modules\Homeroom\Models\StudentAttendance;
use App\Modules\Homeroom\Models\StudentExtracurricular;
use App\Modules\Homeroom\Models\StudentHomeroomNote;
use App\Modules\Homeroom\Models\StudentPersonality;
use App\Modules\Students\Models\Student;
use App\Modules\Students\Models\StudentEnrollment;
use App\Modules\Students\Models\StudentTransfer;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UpdateStudentAction
{
    /**
     * Perbarui biodata lengkap santri dan koreksi rombel jika belum memiliki aktivitas akademik.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(Student $student, array $data, ?int $classroomId = null): Student
    {
        return DB::transaction(function () use ($student, $data, $classroomId): Student {
            $student->update([
                'nis' => $data['nis'],
                'nisn' => $data['nisn'] ?? null,
                'name' => $data['name'],
                'gender' => $data['gender'],
                'birth_place' => $data['birth_place'] ?? null,
                'birth_date' => $data['birth_date'] ?? null,
                'religion' => ($data['religion'] ?? null) ?: 'Islam',
                'family_status' => $data['family_status'] ?? null,
                'birth_order' => isset($data['birth_order']) && $data['birth_order'] !== '' ? (int) $data['birth_order'] : null,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'origin_school' => $data['origin_school'] ?? null,
                'accepted_date' => $data['accepted_date'] ?? null,
                'accepted_grade' => $data['accepted_grade'] ?? null,
                'father_name' => $data['father_name'] ?? null,
                'mother_name' => $data['mother_name'] ?? null,
                'father_job' => $data['father_job'] ?? null,
                'mother_job' => $data['mother_job'] ?? null,
                'parent_address' => $data['parent_address'] ?? null,
                'guardian_name' => $data['guardian_name'] ?? null,
                'guardian_job' => $data['guardian_job'] ?? null,
                'guardian_address' => $data['guardian_address'] ?? null,
            ]);

            $this->syncClassroomPlacement($student, $classroomId);

            return $student;
        });
    }

    public function canRelocateClassroom(Student $student, ?AcademicPeriod $period): bool
    {
        if ($period === null || $student->status !== 'active') {
            return false;
        }

        $hasEnrollment = StudentEnrollment::query()
            ->where('academic_period_id', $period->id)
            ->where('student_id', $student->id)
            ->where('is_active', true)
            ->exists();

        return ! $hasEnrollment || ! $this->hasPeriodActivity($student, $period);
    }

    private function syncClassroomPlacement(Student $student, ?int $classroomId): void
    {
        $activePeriod = AcademicPeriod::active();
        if ($activePeriod === null || $student->status !== 'active' || $classroomId === null) {
            return;
        }

        $existingEnrollment = StudentEnrollment::query()
            ->where('academic_period_id', $activePeriod->id)
            ->where('student_id', $student->id)
            ->where('is_active', true)
            ->first();

        if ($existingEnrollment !== null && $classroomId === $existingEnrollment->classroom_id) {
            return;
        }

        if ($existingEnrollment !== null && $this->hasPeriodActivity($student, $activePeriod)) {
            throw ValidationException::withMessages([
                'classroom_id' => 'Perubahan rombel melalui Ubah Data hanya diizinkan sebelum santri memiliki nilai, absensi, catatan, atau riwayat pindah kelas. Gunakan menu Pindah Kelas untuk perpindahan rombel setingkat.',
            ]);
        }

        $targetClassroom = Classroom::query()->find($classroomId);
        if ($targetClassroom === null || $targetClassroom->academic_period_id !== $activePeriod->id) {
            throw ValidationException::withMessages([
                'classroom_id' => 'Rombel penempatan harus berada pada periode akademik aktif.',
            ]);
        }

        StudentEnrollment::query()->updateOrCreate(
            ['academic_period_id' => $activePeriod->id, 'student_id' => $student->id],
            ['classroom_id' => $targetClassroom->id, 'is_active' => true],
        );
    }

    private function hasPeriodActivity(Student $student, AcademicPeriod $period): bool
    {
        $periodScope = ['academic_period_id' => $period->id, 'student_id' => $student->id];

        foreach ([StudentAttendance::class, StudentPersonality::class, StudentHomeroomNote::class, StudentAchievement::class, StudentExtracurricular::class, StudentTransfer::class] as $modelClass) {
            if ($modelClass::query()->where($periodScope)->exists()) {
                return true;
            }
        }

        $hasAssignmentScores = FinalGrade::query()
            ->where('student_id', $student->id)
            ->whereHas('teachingAssignment', static fn ($q) => $q->where('academic_period_id', $period->id))
            ->exists()
            || TermExamScore::query()
                ->where('student_id', $student->id)
                ->whereHas('teachingAssignment', static fn ($q) => $q->where('academic_period_id', $period->id))
                ->exists();

        if ($hasAssignmentScores) {
            return true;
        }

        return SumatifScore::query()
            ->where('student_id', $student->id)
            ->whereHas('assessment.teachingAssignment', static fn ($q) => $q->where('academic_period_id', $period->id))
            ->exists();
    }
}
