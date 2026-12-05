<?php

use App\Modules\Academic\Actions\UpdatePrintSettingsAction;
use App\Modules\Academic\Actions\UpdateSchoolProfileAction;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\SchoolProfile;
use App\Modules\AccessControl\Actions\CompleteInitialSetupAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

/**
 * @var list<string>
 */
$uploadFallbackTempFiles = [];

afterEach(function () use (&$uploadFallbackTempFiles): void {
    foreach ($uploadFallbackTempFiles as $path) {
        @unlink($path);
    }
    $uploadFallbackTempFiles = [];
});

function makeUnresolvableRealPathUpload(string $filename = 'logo.png'): UploadedFile
{
    global $uploadFallbackTempFiles;

    $fake = UploadedFile::fake()->image($filename, 120, 120);
    $copyPath = tempnam(sys_get_temp_dir(), 'rdm_upload_').'.png';
    file_put_contents($copyPath, (string) file_get_contents($fake->getPathname()));
    $uploadFallbackTempFiles[] = $copyPath;

    return new class($copyPath, $filename, 'image/png', null, true) extends UploadedFile
    {
        public function getRealPath(): string|false
        {
            return false;
        }
    };
}

it('berhasil menyimpan logo setup awal saat getRealPath mengembalikan false', function () {
    Storage::fake('public');

    $logo = makeUnresolvableRealPathUpload('setup-logo.png');

    app(CompleteInitialSetupAction::class)->execute([
        'name' => 'MTs Contoh Fallback',
        'school_type' => 'mts',
        'npsn' => '20288888',
        'admin_name' => 'Admin Contoh',
        'admin_email' => 'admin.fallback@contoh.test',
        'admin_password' => 'Contoh@2026',
    ], $logo);

    $school = SchoolProfile::query()->firstOrFail();
    expect($school->app_logo_path)->not->toBeNull();
    Storage::disk('public')->assertExists($school->app_logo_path);
});

it('berhasil menyimpan logo profil madrasah saat getRealPath mengembalikan false', function () {
    Storage::fake('public');
    $this->seed();

    $logo = makeUnresolvableRealPathUpload('profile-logo.png');

    $school = app(UpdateSchoolProfileAction::class)->execute([
        'name' => 'MTs Contoh Profil',
    ], $logo);

    expect($school->app_logo_path)->not->toBeNull();
    Storage::disk('public')->assertExists($school->app_logo_path);
});

it('berhasil menyimpan logo pengaturan cetak saat getRealPath mengembalikan false', function () {
    Storage::fake('public');
    $this->seed();

    $period = AcademicPeriod::active();
    $school = SchoolProfile::current();
    $leftLogo = makeUnresolvableRealPathUpload('left-logo.png');
    $rightLogo = makeUnresolvableRealPathUpload('right-logo.png');

    app(UpdatePrintSettingsAction::class)->execute($period, $school, [
        'print_logo_left_mode' => 'custom',
        'print_logo_right_mode' => 'custom',
        'print_kop_mode' => 'sync',
        'report_place' => 'Bandung',
        'top_rank_limit' => 5,
    ], $leftLogo, $rightLogo);

    $school->refresh();
    expect($school->print_logo_left_path)->not->toBeNull()
        ->and($school->print_logo_right_path)->not->toBeNull();
    Storage::disk('public')->assertExists($school->print_logo_left_path);
    Storage::disk('public')->assertExists($school->print_logo_right_path);
});
