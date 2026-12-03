<?php

namespace App\Modules\Homeroom\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'coordinator_id', 'schedule'])]
class Extracurricular extends Model
{
    /**
     * @return BelongsTo<User, $this>
     */
    public function coordinator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'coordinator_id');
    }

    /**
     * @return HasMany<StudentExtracurricular, $this>
     */
    public function records(): HasMany
    {
        return $this->hasMany(StudentExtracurricular::class);
    }
}
