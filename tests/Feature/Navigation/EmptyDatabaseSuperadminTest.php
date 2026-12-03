<?php

use App\Models\User;
use Database\Seeders\CleanSetupSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('mengizinkan superadmin membuka seluruh halaman admin saat database masih kosong tanpa data contoh', function (string $uri) {
    $this->seed(CleanSetupSeeder::class);

    $superadmin = User::query()->where('nuptk', '121232040168')->firstOrFail();

    $this->actingAs($superadmin)
        ->get($uri)
        ->assertOk();
})->with([
    '/beranda',
    '/lembaga/profil',
    '/akademik',
    '/lembaga/mapel',
    '/lembaga/mapel?tab=kelompok',
    '/lembaga/kelas',
    '/guru/mengajar',
    '/pengguna',
    '/administrasi/peran',
    '/administrasi/backup-restore',
    '/santri',
    '/santri/pindah-kelas',
    '/santri/naik-kelas',
    '/santri/alumni-mutasi',
    '/rapor/ekstrakurikuler',
    '/rapor/pengaturan-cetak',
    '/rapor/status-nilai',
    '/rapor',
]);
