<?php

use App\Modules\Grading\Actions\CalculateFinalGradeAction;
use App\Shared\Support\TerbilangHelper;

it('menghitung RPH sesuai aturan minimal dua nilai harian atau satu nilai langsung', function () {
    $calculator = new CalculateFinalGradeAction;

    $empty = $calculator->computeStudentMetrics([], null, null, 3, 0, 1, 75);
    expect($empty['rph'])->toBeNull()
        ->and($empty['hpa'])->toBeNull()
        ->and($empty['is_passed'])->toBeFalse();

    $single = $calculator->computeStudentMetrics([85, null], null, 85, 3, 0, 1, 75);
    expect($single['rph'])->toBe(85)
        ->and($single['hpa'])->toBe(85)
        ->and($single['predicate'])->toBe('B')
        ->and($single['is_passed'])->toBeTrue();

    $multi = $calculator->computeStudentMetrics([80, 91, 90], null, 95, 3, 0, 1, 75);
    expect($multi['rph'])->toBe(87)
        ->and($multi['hpa'])->toBe(89)
        ->and($multi['predicate'])->toBe('B')
        ->and($multi['is_passed'])->toBeTrue();
});

it('menghitung HPA dengan bobot NH PTS PAS serta status tuntas terhadap KKM', function () {
    $calculator = new CalculateFinalGradeAction;

    $passed = $calculator->computeStudentMetrics([90, 94], 90, 92, 50, 20, 30, 80);
    expect($passed['rph'])->toBe(92)
        ->and($passed['hpa'])->toBe(92)
        ->and($passed['predicate'])->toBe('A')
        ->and($passed['is_passed'])->toBeTrue();

    $failed = $calculator->computeStudentMetrics([70, 74], 70, 72, 70, 0, 30, 75);
    expect($failed['rph'])->toBe(72)
        ->and($failed['hpa'])->toBe(72)
        ->and($failed['predicate'])->toBe('C')
        ->and($failed['is_passed'])->toBeFalse();
});

it('menormalkan bobot saat ada komponen nilai masih kosong namun tetap menghitung angka nol eksplisit', function () {
    $calculator = new CalculateFinalGradeAction;

    // RPH masih kosong (null), PTS=80 (bobot 2), PAS=80 (bobot 1) -> dihitung proporsional dari komponen terisi = 80
    $partial = $calculator->computeStudentMetrics([], 80, 80, 2, 2, 1, 75);
    expect($partial['rph'])->toBeNull()
        ->and($partial['hpa'])->toBe(80)
        ->and($partial['predicate'])->toBe('B')
        ->and($partial['is_passed'])->toBeTrue();

    // RPH bernilai 0 eksplisit -> dihitung penuh: (0*2 + 80*2 + 80*1) / 5 = 48
    $explicitZero = $calculator->computeStudentMetrics([0], 80, 80, 2, 2, 1, 75);
    expect($explicitZero['rph'])->toBe(0)
        ->and($explicitZero['hpa'])->toBe(48)
        ->and($explicitZero['predicate'])->toBe('D')
        ->and($explicitZero['is_passed'])->toBeFalse();
});

it('mengonversi nilai angka ke teks terbilang dan predikat huruf dengan benar', function () {
    expect(TerbilangHelper::scoreWords(null))->toBe('—')
        ->and(TerbilangHelper::scoreWords(0))->toBe('Nol')
        ->and(TerbilangHelper::scoreWords(15))->toBe('Lima Belas')
        ->and(TerbilangHelper::scoreWords(86))->toBe('Delapan Puluh Enam')
        ->and(TerbilangHelper::scoreWords(100))->toBe('Seratus')
        ->and(TerbilangHelper::mapelPredicate(91))->toBe('A')
        ->and(TerbilangHelper::mapelPredicate(75))->toBe('B')
        ->and(TerbilangHelper::mapelPredicate(60))->toBe('C')
        ->and(TerbilangHelper::mapelPredicate(45))->toBe('D')
        ->and(TerbilangHelper::mapelPredicate(30))->toBe('E');
});
