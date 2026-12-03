<?php

namespace App\Modules\Grading\Models;

use App\Modules\Academic\Models\TeachingAssignment;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['teaching_assignment_id', 'title', 'sort_order'])]
class SumatifAssessment extends Model
{
    /**
     * @return BelongsTo<TeachingAssignment, $this>
     */
    public function teachingAssignment(): BelongsTo
    {
        return $this->belongsTo(TeachingAssignment::class);
    }

    /**
     * @return HasMany<SumatifScore, $this>
     */
    public function scores(): HasMany
    {
        return $this->hasMany(SumatifScore::class);
    }
}
