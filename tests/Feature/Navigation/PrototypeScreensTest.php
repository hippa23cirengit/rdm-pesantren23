<?php

use App\Models\User;
use App\Modules\AccessControl\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('menolak tamu mengakses halaman modul dan mengarahkan ke halaman masuk', function (string $uri) {
    $this->get($uri)->assertRedirect(route('login'));
})->with([
    '/lembaga/profil',
    '/akademik',
    '/lembaga/mapel',
    '/lembaga/kelas',
    '/guru/mengajar',
    '/pengguna',
    '/administrasi/peran',
    '/administrasi/backup-restore',
    '/santri',
    '/santri/pindah-kelas',
    '/santri/naik-kelas',
    '/santri/alumni-mutasi',
    '/penilaian',
    '/penilaian/bobot',
    '/penilaian/sumatif',
    '/penilaian/sas',
    '/tugas-tambahan/ekstrakurikuler',
    '/wali-kelas',
    '/wali-kelas/santri',
    '/wali-kelas/absensi-kepribadian',
    '/wali-kelas/prestasi',
    '/wali-kelas/catatan',
    '/rapor/ekstrakurikuler',
    '/rapor/pengaturan-cetak',
    '/rapor/status-nilai',
    '/rapor',
]);

it('mengizinkan proktor mengakses halaman administrasi dan manajemen lembaga', function (string $uri, string $expectedText) {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();

    $this->actingAs($proktor)
        ->get($uri)
        ->assertOk()
        ->assertSee('Logo PPI 23.png')
        ->assertSee($expectedText);
})->with([
    ['/lembaga/profil', 'Identitas Lembaga & Pimpinan'],
    ['/akademik', 'Daftar Rombel & Wali Kelas'],
    ['/lembaga/mapel', 'Daftar Mata Pelajaran & KKM'],
    ['/lembaga/mapel?tab=kelompok', 'Master Kelompok Mata Pelajaran'],
    ['/lembaga/kelas', 'Daftar Rombongan Belajar & Wali Kelas'],
    ['/guru/mengajar', 'Penugasan Guru Mengajar per Kelas'],
    ['/pengguna', 'Daftar Akun Guru & Staf'],
    ['/administrasi/peran', 'Daftar Peran & Izin Granular'],
    ['/administrasi/backup-restore', 'Buat Cadangan Data (.rdm)'],
    ['/santri', 'Daftar Santri Aktif & Riwayat Mutasi'],
    ['/santri/pindah-kelas', 'Perpindahan Rombel Dalam Periode Berjalan'],
    ['/santri/naik-kelas', 'Proses Kenaikan Kelas & Kelulusan Massal'],
    ['/santri/alumni-mutasi', 'Arsip Alumni & Santri Mutasi Keluar'],
    ['/rapor/ekstrakurikuler', 'Master Kegiatan Ekstrakurikuler'],
    ['/rapor/pengaturan-cetak', 'Pengaturan Cetak Rapor & Leger'],
    ['/rapor/status-nilai', 'Monitoring Status Pengisian & Pengiriman Nilai'],
    ['/rapor', 'Cetak Massal & Daftar Rapor Santri'],
]);

it('mengizinkan guru mapel dan wali kelas mengakses halaman tugas masing-masing', function () {
    $this->seed();

    $guru = User::query()->where('email', 'guru@contoh.test')->firstOrFail();

    $this->actingAs($guru)->get(route('grading.index'))->assertOk()->assertSee('Penilaian Fiqih — VII A');
    $this->actingAs($guru)->get(route('grading.weights'))->assertOk()->assertSee('Jumlah Jam Perminggu');
    $this->actingAs($guru)->get(route('grading.sumatif'))->assertOk()->assertSee('Nilai Sumatif / Harian');
    $this->actingAs($guru)->get(route('grading.sas'))->assertOk()->assertSee('Nilai PAS / SAS');

    $this->actingAs($guru)->get(route('academic.index'))->assertForbidden();
    $this->actingAs($guru)->get(route('academic.assignments'))->assertForbidden();
    $this->actingAs($guru)->get(route('students.index'))->assertForbidden();

    $waliKelas = User::query()->where('email', 'fatimah@contoh.test')->firstOrFail();

    $this->actingAs($waliKelas)->get(route('homeroom.index'))->assertOk()->assertSee('Pantau Progres Setoran Nilai');
    $this->actingAs($waliKelas)->get(route('homeroom.students'))->assertOk()->assertSee('Data Santri Kelas Binaan');
    $this->actingAs($waliKelas)->get(route('homeroom.attendance'))->assertOk()->assertSee('Absensi Semester & 6 Aspek Kepribadian');
    $this->actingAs($waliKelas)->get(route('homeroom.achievements'))->assertOk()->assertSee('Catatan Prestasi Santri');
    $this->actingAs($waliKelas)->get(route('homeroom.notes'))->assertOk()->assertSee('Catatan Wali Kelas & Keputusan Kenaikan');
    $this->actingAs($waliKelas)->get(route('grading.status'))->assertOk();
    $this->actingAs($waliKelas)->get(route('report-cards.index'))->assertOk();
    $this->actingAs($waliKelas)->get(route('academic.index'))->assertForbidden();
    $this->actingAs($waliKelas)->get(route('report-cards.settings'))->assertForbidden();

    $proktor = User::factory()->create();
    $proktor->roles()->attach(Role::query()->where('slug', 'proktor')->firstOrFail());
    $this->actingAs($proktor)->get(route('grading.index'))->assertForbidden();
});

it('menampilkan sidebar mata pelajaran dan tugas tambahan untuk akun guru merangkap wali kelas', function () {
    $this->seed();

    $guruWalas = User::query()->where('email', 'guru@contoh.test')->firstOrFail();

    $this->actingAs($guruWalas)
        ->get(route('grading.index', ['mapel' => 'FQH-8', 'kelas' => 'VIII A']))
        ->assertOk()
        ->assertSee('Mata Pelajaran Diampu')
        ->assertSee('Fiqih')
        ->assertSee('Tahfidz Al-Quran')
        ->assertSee('Tugas Tambahan')
        ->assertSee('Pramuka')
        ->assertSee('Wali Kelas (VII A)')
        ->assertSee('Penilaian Fiqih — VIII A')
        ->assertDontSee('Pengaturan Akademik');
});

it('menyaring daftar santri dan daftar mengajar berdasarkan kelas terpilih', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();

    $this->actingAs($proktor)
        ->get(route('students.index', ['rombel' => 'VII A']))
        ->assertOk()
        ->assertSee('Ahmad Fulan')
        ->assertDontSee('Aisyah Fulanah');

    $this->actingAs($proktor)
        ->get(route('academic.assignments', ['kelas' => 'IX A']))
        ->assertOk()
        ->assertSee('FQH-9')
        ->assertDontSee('MTK-7');
});
