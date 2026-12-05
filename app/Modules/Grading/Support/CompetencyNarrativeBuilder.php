<?php

namespace App\Modules\Grading\Support;

use App\Modules\Grading\Models\SumatifAssessment;
use App\Modules\Grading\Models\SumatifScore;
use Illuminate\Support\Collection;

class CompetencyNarrativeBuilder
{
    /**
     * Susun teks Capaian Kompetensi standar RDM dari nilai TP Sumatif (atau fallback HPA vs KKM).
     *
     * @param  Collection<int, SumatifAssessment>|null  $assessments
     * @param  Collection<int, SumatifScore>|null  $studentSumatif  Dikunci berdasarkan sumatif_assessment_id
     */
    public static function build(
        string $subjectName,
        ?int $score,
        int $kkm,
        ?Collection $assessments = null,
        ?Collection $studentSumatif = null,
    ): string {
        if ($assessments !== null && $studentSumatif !== null && $assessments->isNotEmpty()) {
            $evaluated = $assessments
                ->filter(static fn (SumatifAssessment $assessment): bool => trim((string) ($assessment->material_summary ?? '')) !== ''
                    && $studentSumatif->get($assessment->id)?->score !== null)
                ->map(static function (SumatifAssessment $assessment) use ($studentSumatif, $kkm): array {
                    $tpScore = (int) $studentSumatif->get($assessment->id)->score;
                    $threshold = (int) ($assessment->threshold_score ?? $kkm);

                    return [
                        'summary' => rtrim(trim((string) $assessment->material_summary), '.'),
                        'score' => $tpScore,
                        'threshold' => $threshold,
                        'label' => SumatifAssessment::achievementLabel($tpScore, $threshold),
                    ];
                })
                ->values();

            if ($evaluated->isNotEmpty()) {
                $passed = $evaluated->filter(static fn (array $item): bool => $item['score'] >= $item['threshold']);
                $belowThreshold = $evaluated->filter(static fn (array $item): bool => $item['score'] < $item['threshold']);
                $parts = [];

                if ($passed->isNotEmpty()) {
                    $highest = $passed->sortByDesc('score')->first();
                    $qualifier = match ($highest['label']) {
                        'Sangat Baik' => 'sangat baik',
                        'Cukup' => 'cukup',
                        default => 'baik',
                    };
                    $parts[] = "Menunjukkan penguasaan yang {$qualifier} dalam {$highest['summary']}.";
                }

                if ($belowThreshold->isNotEmpty()) {
                    $lowest = $belowThreshold->sortBy('score')->first();
                    $parts[] = "Perlu bimbingan dan pendampingan lebih lanjut dalam {$lowest['summary']}.";
                }

                if ($parts !== []) {
                    return implode(' ', $parts);
                }
            }
        }

        if ($score === null) {
            return '';
        }

        if ($score >= 90) {
            return "Menunjukkan penguasaan yang sangat baik dalam memahami dan menerapkan kompetensi {$subjectName}.";
        }

        if ($score >= $kkm) {
            return "Menunjukkan penguasaan yang baik dalam memahami materi pokok {$subjectName}.";
        }

        return "Perlu bimbingan dan pendampingan lebih lanjut untuk mencapai ketuntasan pada {$subjectName}.";
    }
}
