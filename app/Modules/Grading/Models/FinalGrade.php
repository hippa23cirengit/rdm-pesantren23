<?php

namespace App\Modules\Grading\Models;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Students\Models\Student;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['teaching_assignment_id', 'student_id', 'rph', 'pts', 'pas', 'hpa', 'predicate', 'is_passed', 'competency_description', 'is_competency_customized'])]
class FinalGrade extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_passed' => 'boolean',
            'is_competency_customized' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<TeachingAssignment, $this>
     */
    public function teachingAssignment(): BelongsTo
    {
        return $this->belongsTo(TeachingAssignment::class);
    }

    /**
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
