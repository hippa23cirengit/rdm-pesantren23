<?php

namespace App\Modules\Grading\Models;

use App\Modules\Students\Models\Student;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['sumatif_assessment_id', 'student_id', 'score'])]
class SumatifScore extends Model
{
    /**
     * @return BelongsTo<SumatifAssessment, $this>
     */
    public function assessment(): BelongsTo
    {
        return $this->belongsTo(SumatifAssessment::class, 'sumatif_assessment_id');
    }

    /**
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
