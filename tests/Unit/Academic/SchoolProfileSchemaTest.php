<?php

use App\Modules\Academic\Models\SchoolProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

it('menyediakan kolom mudir_nip pada tabel school_profiles', function () {
    expect(Schema::hasColumn('school_profiles', 'mudir_nip'))->toBeTrue();

    $profile = SchoolProfile::query()->create([
        'name' => 'MTs Contoh',
        'mudir' => 'Ustadz Ahmad Fulan',
        'mudir_nip' => '197501012005011001',
    ]);

    expect($profile->fresh()->mudir_nip)->toBe('197501012005011001')
        ->and($profile->resolvedKopLines()['line2'])->toBe('MTs Contoh');

    $profile->update([
        'print_kop_mode' => 'custom',
        'print_kop_line1' => 'YAYASAN PESANTREN CONTOH',
        'print_kop_line2' => 'MTs CONTOH KUSTOM',
        'print_kop_line3' => 'Jl. Pendidikan No. 10',
        'print_kop_line4' => 'NSM: 121232040000',
    ]);

    expect($profile->fresh()->resolvedKopLines())->toBe([
        'line1' => 'YAYASAN PESANTREN CONTOH',
        'line2' => 'MTs CONTOH KUSTOM',
        'line3' => 'Jl. Pendidikan No. 10',
        'line4' => 'NSM: 121232040000',
    ]);
});
