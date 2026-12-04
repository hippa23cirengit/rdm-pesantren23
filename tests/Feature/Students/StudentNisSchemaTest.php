<?php

use App\Modules\Students\Models\Student;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('mengizinkan beberapa santri disimpan tanpa NIS (null atau string kosong) dengan NISN unik', function () {
    $studentA = Student::query()->create([
        'nis' => null,
        'nisn' => '0123456701',
        'name' => 'Santri Tanpa NIS Satu',
        'gender' => 'L',
        'status' => 'active',
    ]);

    $studentB = Student::query()->create([
        'nis' => '   ',
        'nisn' => '0123456702',
        'name' => 'Santri Tanpa NIS Dua',
        'gender' => 'P',
        'status' => 'active',
    ]);

    expect($studentA->fresh()->nis)->toBeNull()
        ->and($studentB->fresh()->nis)->toBeNull()
        ->and($studentA->fresh()->nisn)->toBe('0123456701')
        ->and($studentB->fresh()->nisn)->toBe('0123456702');
});

it('tetap menjaga keunikan kolom NIS jika diisi', function () {
    Student::query()->create([
        'nis' => '2026901',
        'nisn' => '0123456703',
        'name' => 'Santri Dengan NIS Satu',
        'gender' => 'L',
        'status' => 'active',
    ]);

    expect(static fn () => Student::query()->create([
        'nis' => '2026901',
        'nisn' => '0123456704',
        'name' => 'Santri Dengan NIS Duplikat',
        'gender' => 'P',
        'status' => 'active',
    ]))->toThrow(QueryException::class);
});
