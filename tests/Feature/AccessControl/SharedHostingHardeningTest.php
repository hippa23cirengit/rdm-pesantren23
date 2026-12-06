<?php

use App\Models\User;
use App\Modules\Academic\Actions\UpdatePrintSettingsAction;
use App\Modules\Academic\Actions\UpdateSchoolProfileAction;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\SchoolProfile;
use App\Modules\AccessControl\Actions\CompleteInitialSetupAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

uses(RefreshDatabase::class);

function makeUnreadableUploadedFile(string $filename = 'logo.png'): UploadedFile
{
    $tmpPath = tempnam(sys_get_temp_dir(), 'rdm_missing_');
    file_put_contents($tmpPath, 'dummy');
    $file = new UploadedFile($tmpPath, $filename, 'image/png', UPLOAD_ERR_OK, true);
    @unlink($tmpPath);

    return $file;
}

it('tidak melakukan double-escape ampersand pada prop label atau title komponen Blade', function () {
    $this->seed();

    $guru = User::query()->where('email', 'guru@contoh.test')->firstOrFail();
    $admin = User::query()->where('email', 'guru.admin@contoh.test')->firstOrFail();

    $this->actingAs($guru)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Data Diri Guru & Hak Akses')
        ->assertDontSee('&amp;amp;', false);

    $this->actingAs($admin)
        ->get(route('report-cards.settings'))
        ->assertOk()
        ->assertSee('Logo Kanan (Kop & Sampul Utama)')
        ->assertDontSee('&amp;amp;', false);
});

it('merender halaman pengaturan cetak dengan pratinjau kop dan visibilitas input langsung dari server tanpa x-cloak atau ketergantungan Alpine', function () {
    Storage::fake('public');
    $this->seed();

    $admin = User::query()->where('email', 'guru.admin@contoh.test')->firstOrFail();
    $school = SchoolProfile::current();
    $logoPath = UploadedFile::fake()->image('app-logo.png', 100, 100)->store('app-logos', 'public');
    $leftPath = UploadedFile::fake()->image('left-logo.png', 100, 100)->store('print-logos', 'public');

    $school->update([
        'name' => 'MTs Tahan Banting 23',
        'address' => 'Jl. Tanpa Alpine No. 1',
        'app_logo_path' => $logoPath,
        'print_logo_left_mode' => 'custom',
        'print_logo_left_path' => $leftPath,
        'print_logo_right_mode' => 'none',
        'print_kop_mode' => 'custom',
        'print_kop_line1' => 'YAYASAN KOP ATAS',
        'print_kop_line2' => 'MTs KUSTOM SERVER',
        'print_kop_line3' => 'Jl. Server Rendered No. 9',
        'print_kop_line4' => 'NSM: 121232040023',
    ]);

    $response = $this->actingAs($admin)
        ->get(route('report-cards.settings'))
        ->assertOk()
        ->assertSee('YAYASAN KOP ATAS')
        ->assertSee('MTs KUSTOM SERVER')
        ->assertSee('Jl. Server Rendered No. 9')
        ->assertSee('NSM: 121232040023');

    $html = $response->getContent();
    $settingsSection = str($html)->after('data-print-settings-root')->before('</main>')->toString();

    expect($settingsSection)->not->toContain('x-cloak')
        ->and($settingsSection)->not->toContain('x-show')
        ->and($settingsSection)->not->toContain('x-text')
        ->and($settingsSection)->not->toContain('x-data')
        ->and($settingsSection)->toContain('data-print-left-upload class=""')
        ->and($settingsSection)->toContain('data-print-right-upload class="hidden"')
        ->and($settingsSection)->toContain('data-print-kop-custom class="grid gap-3 md:grid-cols-2 "')
        ->and($settingsSection)->toContain('data-print-logo-left-img')
        ->and($settingsSection)->not->toContain('data-print-logo-left-img" alt="Logo Kiri" class="h-16 w-16 object-contain hidden"');
});

it('mempercayai header proxy HTTPS dan memuat aset Livewire maupun Vite secara aman di balik reverse proxy', function () {
    $this->seed();
    $admin = User::query()->where('email', 'guru.admin@contoh.test')->firstOrFail();

    $response = $this->actingAs($admin)
        ->withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'rapor.sekolah.sch.id',
            'X-Forwarded-Port' => '443',
        ])
        ->get('/rapor/pengaturan-cetak');

    $response->assertOk();
    $html = $response->getContent();

    expect(request()->isSecure())->toBeTrue()
        ->and($html)->toContain('https://rapor.sekolah.sch.id/')
        ->and($html)->not->toContain('http://rapor.sekolah.sch.id/')
        ->and(file_exists(public_path('vendor/livewire/manifest.json')))->toBeTrue();
});

it('melempar ValidationException berbahasa Indonesia dan mempertahankan logo lama bila PublicUploadHelper gagal menyimpan file', function () {
    Storage::fake('public');

    // 1. CompleteInitialSetupAction gagal upload -> ValidationException, tidak membuat profil/user
    $setupAction = app(CompleteInitialSetupAction::class);
    $setupFn = fn () => $setupAction->execute([
        'name' => 'MTs Gagal Upload',
        'school_type' => 'mts',
        'admin_name' => 'Admin Test',
        'admin_email' => 'admin.gagal@contoh.test',
        'admin_password' => 'Rdm@123456',
    ], makeUnreadableUploadedFile('setup-logo.png'));

    expect($setupFn)->toThrow(ValidationException::class)
        ->and(SchoolProfile::query()->count())->toBe(0)
        ->and(User::query()->count())->toBe(0);

    // Seed normal untuk uji UpdateSchoolProfileAction & UpdatePrintSettingsAction
    $this->seed();
    $school = SchoolProfile::current();
    $period = AcademicPeriod::active();
    $existingAppLogo = UploadedFile::fake()->image('existing-app.png', 100, 100)->store('app-logos', 'public');
    $existingPrintLogo = UploadedFile::fake()->image('existing-print.png', 100, 100)->store('print-logos', 'public');

    $school->update([
        'app_logo_path' => $existingAppLogo,
        'print_logo_left_mode' => 'custom',
        'print_logo_left_path' => $existingPrintLogo,
    ]);

    // 2. UpdateSchoolProfileAction gagal upload -> ValidationException, logo lama tetap aman
    $profileFn = fn () => app(UpdateSchoolProfileAction::class)->execute([
        'name' => $school->name,
    ], makeUnreadableUploadedFile('new-app-logo.png'));

    expect($profileFn)->toThrow(ValidationException::class)
        ->and($school->fresh()->app_logo_path)->toBe($existingAppLogo);
    Storage::disk('public')->assertExists($existingAppLogo);

    // 3. UpdatePrintSettingsAction gagal upload -> ValidationException, print logo lama tetap aman
    $printFn = fn () => app(UpdatePrintSettingsAction::class)->execute(
        period: $period,
        school: $school->fresh(),
        data: [
            'report_place' => 'Bandung',
            'top_rank_limit' => 5,
            'print_logo_left_mode' => 'custom',
            'print_logo_right_mode' => 'default',
            'print_kop_mode' => 'sync',
        ],
        leftLogoFile: makeUnreadableUploadedFile('new-left-logo.png'),
    );

    expect($printFn)->toThrow(ValidationException::class)
        ->and($school->fresh()->print_logo_left_path)->toBe($existingPrintLogo);
    Storage::disk('public')->assertExists($existingPrintLogo);
});
