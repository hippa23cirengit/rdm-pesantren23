<?php

namespace App\Modules\Academic\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'academic_year',
    'semester',
    'is_active',
    'report_place',
    'report_date',
    'watermark_text',
    'show_watermark',
    'top_rank_limit',
    'default_weight_nh',
    'default_weight_pts',
    'default_weight_pas',
    'min_attendance_percent',
    'max_unfinished_subjects',
    'min_attitude_score',
])]
class AcademicPeriod extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'show_watermark' => 'boolean',
            'report_date' => 'date',
        ];
    }

    public static function active(): ?self
    {
        return self::query()->where('is_active', true)->first()
            ?? self::query()->latest('id')->first();
    }

    public function label(): string
    {
        $semesterLabel = ucfirst($this->semester);

        return "{$this->academic_year} • {$semesterLabel}";
    }

    public function startYear(): int
    {
        return self::parseStartYear($this->academic_year);
    }

    public static function parseStartYear(string $academicYear): int
    {
        if (preg_match('/^(\d{4})\/(\d{4})$/', trim($academicYear), $matches) === 1) {
            return (int) $matches[1];
        }

        return 0;
    }

    /**
     * @return HasMany<Classroom, $this>
     */
    public function classrooms(): HasMany
    {
        return $this->hasMany(Classroom::class);
    }

    /**
     * @return HasMany<TeachingAssignment, $this>
     */
    public function teachingAssignments(): HasMany
    {
        return $this->hasMany(TeachingAssignment::class);
    }
}
