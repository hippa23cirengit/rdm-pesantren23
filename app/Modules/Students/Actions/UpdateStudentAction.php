<?php

namespace App\Modules\Students\Actions;

use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Students\Models\Student;
use App\Modules\Students\Models\StudentEnrollment;
use Illuminate\Support\Facades\DB;

class UpdateStudentAction
{
    /**
     * Perbarui biodata lengkap santri dan rombel penempatannya jika diubah.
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

            $activePeriod = AcademicPeriod::active();
            if ($classroomId !== null && $activePeriod !== null && $student->status === 'active') {
                StudentEnrollment::query()->updateOrCreate(
                    [
                        'academic_period_id' => $activePeriod->id,
                        'student_id' => $student->id,
                    ],
                    [
                        'classroom_id' => $classroomId,
                        'is_active' => true,
                    ],
                );
            }

            return $student;
        });
    }
}
