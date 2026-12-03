<?php

namespace App\Modules\Homeroom\Models;

use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Students\Models\Student;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['academic_period_id', 'classroom_id', 'student_id', 'ibadah', 'akhlaq', 'kerajinan', 'kedisiplinan', 'kerapihan', 'kebersihan'])]
class StudentPersonality extends Model
{
    /**
     * @return BelongsTo<AcademicPeriod, $this>
     */
    public function period(): BelongsTo
    {
        return $this->belongsTo(AcademicPeriod::class, 'academic_period_id');
    }

    /**
     * @return BelongsTo<Classroom, $this>
     */
    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    /**
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function averageScore(): int
    {
        return (int) round(($this->ibadah + $this->akhlaq + $this->kerajinan + $this->kedisiplinan + $this->kerapihan + $this->kebersihan) / 6);
    }
}
