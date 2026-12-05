<?php

use App\Modules\Academic\Models\SchoolProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('menyajikan logo unggahan lewat rute aplikasi tanpa bergantung pada symlink public storage', function () {
    Storage::fake('public');

    $appLogo = UploadedFile::fake()->image('app-logo.png', 120, 120);
    $printLogo = UploadedFile::fake()->image('print-logo.png', 120, 120);

    $appLogoPath = Storage::disk('public')->putFile('app-logos', $appLogo);
    $printLogoPath = Storage::disk('public')->putFile('print-logos', $printLogo);

    $school = SchoolProfile::query()->create([
        'name' => 'MTs Contoh Hosting',
        'app_logo_path' => $appLogoPath,
        'print_logo_left_mode' => 'custom',
        'print_logo_left_path' => $printLogoPath,
    ]);

    $appUrl = $school->resolvedAppLogoUrl();
    $printUrl = $school->resolvedLogoUrl('left');

    expect($appUrl)->toBe('/media/'.$appLogoPath)
        ->and($printUrl)->toBe('/media/'.$printLogoPath);

    $this->get($appUrl)
        ->assertOk()
        ->assertHeader('Content-Type', 'image/png');

    $this->get($printUrl)
        ->assertOk()
        ->assertHeader('Content-Type', 'image/png');

    $this->get('/media/app-logos/tidak-ada.png')->assertNotFound();
    $this->get('/media/other/rahasia.txt')->assertNotFound();
    $this->get('/media/app-logos/..%2F..%2F.env')->assertNotFound();
});
