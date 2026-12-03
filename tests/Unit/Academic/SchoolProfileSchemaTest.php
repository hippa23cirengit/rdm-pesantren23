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

    expect($profile->fresh()->mudir_nip)->toBe('197501012005011001');
});
