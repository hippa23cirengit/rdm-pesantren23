<?php

namespace App\Modules\Grading\Models;

use App\Modules\Academic\Models\TeachingAssignment;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['teaching_assignment_id', 'title', 'material_summary', 'threshold_score', 'sort_order'])]
class SumatifAssessment extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'threshold_score' => 'integer',
            'sort_order' => 'integer',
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
     * @return HasMany<SumatifScore, $this>
     */
    public function scores(): HasMany
    {
        return $this->hasMany(SumatifScore::class);
    }

    /**
     * Susun interval ketercapaian bergaya RDM (Belum Tercapai, Cukup, Baik, Sangat Baik) dari nilai batas.
     *
     * @return array<string, array{min: int, max: int, label: string}>
     */
    public static function intervalsFor(int $threshold): array
    {
        $kktp = max(1, min(98, $threshold));
        $totalPassed = 100 - $kktp + 1;
        $cukupWidth = max(1, (int) floor($totalPassed / 3));
        $cukupMax = min(98, $kktp + $cukupWidth - 1);
        $baikMin = $cukupMax + 1;
        $remaining = max(2, 100 - $cukupMax);
        $baikWidth = max(1, (int) round($remaining / 2));
        $baikMax = min(99, $baikMin + $baikWidth - 1);
        $sangatBaikMin = $baikMax + 1;

        return [
            'belum_tercapai' => ['min' => 0, 'max' => $kktp - 1, 'label' => 'Belum Tercapai'],
            'cukup' => ['min' => $kktp, 'max' => $cukupMax, 'label' => 'Cukup'],
            'baik' => ['min' => $baikMin, 'max' => $baikMax, 'label' => 'Baik'],
            'sangat_baik' => ['min' => $sangatBaikMin, 'max' => 100, 'label' => 'Sangat Baik'],
        ];
    }

    /**
     * Tentukan label ketercapaian satu nilai santri terhadap nilai batas ketercapaian.
     */
    public static function achievementLabel(?int $score, int $threshold): string
    {
        if ($score === null) {
            return '—';
        }

        $intervals = self::intervalsFor($threshold);

        if ($score <= $intervals['belum_tercapai']['max']) {
            return $intervals['belum_tercapai']['label'];
        }

        if ($score <= $intervals['cukup']['max']) {
            return $intervals['cukup']['label'];
        }

        if ($score <= $intervals['baik']['max']) {
            return $intervals['baik']['label'];
        }

        return $intervals['sangat_baik']['label'];
    }
}
