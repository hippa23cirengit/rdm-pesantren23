<?php

namespace App\Modules\Homeroom\Actions;

use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Homeroom\Models\Extracurricular;
use App\Modules\Homeroom\Models\StudentExtracurricular;
use App\Modules\Students\Models\Student;

class EnrollExtracurricularStudentAction
{
    /**
     * Daftarkan santri sebagai peserta ekstrakurikuler pada periode aktif.
     */
    public function execute(AcademicPeriod $period, Extracurricular $extracurricular, Student $student): StudentExtracurricular
    {
        return StudentExtracurricular::query()->firstOrCreate(
            [
                'academic_period_id' => $period->id,
                'extracurricular_id' => $extracurricular->id,
                'student_id' => $student->id,
            ],
            [
                'score' => 85,
                'predicate' => 'Baik',
            ],
        );
    }
}
