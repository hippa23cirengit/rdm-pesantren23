<?php

use App\Models\User;
use App\Modules\AccessControl\Actions\CreateBackupAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;

uses(RefreshDatabase::class);

it('mewajibkan autentikasi untuk membuka halaman Catatan Rilis', function () {
    $this->get('/catatan-rilis')->assertRedirect(route('login'));
});

it('menampilkan halaman Catatan Rilis berbahasa Indonesia untuk guru maupun proktor dan versi dinamis di UI serta backup', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $guru = User::query()->where('email', 'guru@contoh.test')->firstOrFail();
    $version = config('app.version');

    $this->actingAs($guru)
        ->get(route('release-notes.index'))
        ->assertOk()
        ->assertSee("Apa yang Baru di Versi {$version}")
        ->assertSee('Pembaruan Utama')
        ->assertSee('Peningkatan')
        ->assertDontSee('Kontributor:')
        ->assertSee('1.0.0')
        ->assertSee('0.1.0');

    $this->actingAs($proktor)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee("RDM Internal v{$version}")
        ->assertSee(route('release-notes.index'));

    $backupFile = app(CreateBackupAction::class)->execute($proktor);
    $backupPath = storage_path('app/backups/'.$backupFile);
    $decoded = json_decode(File::get($backupPath), true);

    expect($decoded)->toBeArray()
        ->and($decoded['app_version'] ?? null)->toBe($version);

    @unlink($backupPath);
});
