<?php

namespace App\Modules\Academic\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['subject_id', 'grade_level', 'kkm'])]
class SubjectGradeLevel extends Model
{
    /**
     * Urutan tingkat standar MTs.
     *
     * @var list<string>
     */
    public const GRADE_ORDER = ['VII', 'VIII', 'IX'];

    /**
     * @return BelongsTo<Subject, $this>
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
}
