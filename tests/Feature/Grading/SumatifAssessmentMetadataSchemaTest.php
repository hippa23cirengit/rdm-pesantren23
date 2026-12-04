<?php

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Models\SumatifAssessment;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('menyimpan ringkasan TP/LM dan nilai batas ketercapaian pada sumatif_assessments', function () {
    $this->seed();

    $assignment = TeachingAssignment::query()->firstOrFail();

    $assessment = SumatifAssessment::query()->create([
        'teaching_assignment_id' => $assignment->id,
        'title' => 'TP 1',
        'material_summary' => 'Kondisi bangsa Arab sebelum adanya Islam',
        'threshold_score' => 75,
        'sort_order' => 1,
    ]);

    $fresh = $assessment->fresh();

    expect($fresh->material_summary)->toBe('Kondisi bangsa Arab sebelum adanya Islam')
        ->and($fresh->threshold_score)->toBe(75)
        ->and($fresh->sort_order)->toBe(1);
});

it('menghitung interval ketercapaian dan predikat RDM secara presisi dari batas ketercapaian', function () {
    $intervals75 = SumatifAssessment::intervalsFor(75);

    expect($intervals75['belum_tercapai'])->toMatchArray(['min' => 0, 'max' => 74])
        ->and($intervals75['cukup'])->toMatchArray(['min' => 75, 'max' => 82])
        ->and($intervals75['baik'])->toMatchArray(['min' => 83, 'max' => 91])
        ->and($intervals75['sangat_baik'])->toMatchArray(['min' => 92, 'max' => 100]);

    expect(SumatifAssessment::achievementLabel(null, 75))->toBe('—')
        ->and(SumatifAssessment::achievementLabel(74, 75))->toBe('Belum Tercapai')
        ->and(SumatifAssessment::achievementLabel(75, 75))->toBe('Cukup')
        ->and(SumatifAssessment::achievementLabel(80, 75))->toBe('Cukup')
        ->and(SumatifAssessment::achievementLabel(85, 75))->toBe('Baik')
        ->and(SumatifAssessment::achievementLabel(95, 75))->toBe('Sangat Baik');
});
