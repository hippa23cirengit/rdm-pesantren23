<?php

use App\Models\User;
use App\Modules\AccessControl\Models\Role;
use Database\Seeders\AccessControlSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('menolak tamu mengakses halaman modul prototipe dan mengarahkan ke halaman masuk', function (string $uri) {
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

it('mengizinkan proktor mengakses seluruh kerangka halaman UI MVP', function (string $uri, string $expectedText) {
    $this->seed(AccessControlSeeder::class);

    $proktor = User::factory()->create();
    $proktor->roles()->attach(Role::query()->where('slug', 'proktor')->firstOrFail());

    $this->actingAs($proktor)
        ->get($uri)
        ->assertOk()
        ->assertSee('Logo PPI 23.png')
        ->assertSee($expectedText);
})->with([
    ['/lembaga/profil', 'Identitas Lembaga & Pimpinan'],
    ['/akademik', 'Daftar Rombel & Wali Kelas'],
    ['/lembaga/mapel', 'Daftar Mata Pelajaran & KKM'],
    ['/lembaga/kelas', 'Daftar Rombongan Belajar & Wali Kelas'],
    ['/guru/mengajar', 'Penugasan Guru Mengajar per Kelas'],
    ['/pengguna', 'Daftar Akun Guru & Staf'],
    ['/administrasi/peran', 'Daftar Peran & Izin Granular'],
    ['/administrasi/backup-restore', 'Buat Cadangan Data (.rdm)'],
    ['/santri', 'Daftar Santri Aktif & Riwayat Mutasi'],
    ['/santri/pindah-kelas', 'Perpindahan Rombel Dalam Periode Berjalan'],
    ['/santri/naik-kelas', 'Proses Kenaikan Kelas & Kelulusan Massal'],
    ['/santri/alumni-mutasi', 'Arsip Alumni & Santri Mutasi Keluar'],
    ['/penilaian', 'Penilaian Fiqih — VII A'],
    ['/penilaian/bobot', 'Jumlah Jam Perminggu'],
    ['/penilaian/sumatif', 'Nilai Sumatif / Harian'],
    ['/penilaian/sas', 'Nilai PAS / SAS'],
    ['/tugas-tambahan/ekstrakurikuler', 'Penilaian Pembina Ekstrakurikuler'],
    ['/wali-kelas', 'Pantau Progres Setoran Nilai'],
    ['/wali-kelas/santri', 'Data Santri Kelas Binaan'],
    ['/wali-kelas/absensi-kepribadian', 'Absensi Semester & 6 Aspek Kepribadian'],
    ['/wali-kelas/prestasi', 'Catatan Prestasi Santri'],
    ['/wali-kelas/catatan', 'Catatan Wali Kelas & Keputusan Kenaikan'],
    ['/rapor/ekstrakurikuler', 'Master Kegiatan Ekstrakurikuler'],
    ['/rapor/pengaturan-cetak', 'Pengaturan Cetak Rapor & Leger'],
    ['/rapor/status-nilai', 'Monitoring Status Pengisian & Pengiriman Nilai'],
    ['/rapor', 'Cetak Massal & Daftar Rapor Santri'],
]);

it('membatasi akses halaman modul berdasarkan izin granular peran', function () {
    $this->seed(AccessControlSeeder::class);

    $guru = User::factory()->create();
    $guru->roles()->attach(Role::query()->where('slug', 'guru_mapel')->firstOrFail());

    $this->actingAs($guru)->get(route('grading.index'))->assertOk();
    $this->actingAs($guru)->get(route('grading.weights'))->assertOk();
    $this->actingAs($guru)->get(route('grading.sumatif'))->assertOk();
    $this->actingAs($guru)->get(route('grading.sas'))->assertOk();
    $this->actingAs($guru)->get(route('academic.index'))->assertForbidden();
    $this->actingAs($guru)->get(route('academic.assignments'))->assertForbidden();
    $this->actingAs($guru)->get(route('students.index'))->assertForbidden();
    $this->actingAs($guru)->get(route('homeroom.index'))->assertForbidden();
    $this->actingAs($guru)->get(route('report-cards.index'))->assertForbidden();
    $this->actingAs($guru)->get(route('users.index'))->assertForbidden();

    $waliKelas = User::factory()->create();
    $waliKelas->roles()->attach(Role::query()->where('slug', 'wali_kelas')->firstOrFail());

    $this->actingAs($waliKelas)->get(route('homeroom.index'))->assertOk();
    $this->actingAs($waliKelas)->get(route('homeroom.students'))->assertOk();
    $this->actingAs($waliKelas)->get(route('homeroom.attendance'))->assertOk();
    $this->actingAs($waliKelas)->get(route('homeroom.achievements'))->assertOk();
    $this->actingAs($waliKelas)->get(route('homeroom.notes'))->assertOk();
    $this->actingAs($waliKelas)->get(route('homeroom.extracurricular-duty'))->assertOk();
    $this->actingAs($waliKelas)->get(route('grading.status'))->assertOk();
    $this->actingAs($waliKelas)->get(route('report-cards.index'))->assertOk();
    $this->actingAs($waliKelas)->get(route('grading.index'))->assertForbidden();
    $this->actingAs($waliKelas)->get(route('academic.index'))->assertForbidden();
    $this->actingAs($waliKelas)->get(route('report-cards.settings'))->assertForbidden();
});

it('menampilkan sidebar mata pelajaran dan tugas tambahan untuk akun guru merangkap wali kelas', function () {
    $this->seed(AccessControlSeeder::class);

    $guruWalas = User::factory()->create();
    $guruWalas->roles()->attach(Role::query()->whereIn('slug', ['guru_mapel', 'wali_kelas'])->pluck('id'));

    $this->actingAs($guruWalas)
        ->get(route('grading.index', ['mapel' => 'fqh', 'kelas' => 'VII B']))
        ->assertOk()
        ->assertSee('Mata Pelajaran Diampu')
        ->assertSee('Fiqih')
        ->assertSee('Aqidah Akhlaq')
        ->assertSee('Tugas Tambahan')
        ->assertSee('Pramuka')
        ->assertSee('Wali Kelas (VII A)')
        ->assertSee('Penilaian Fiqih — VII B')
        ->assertDontSee('Pengaturan Akademik');
});

it('menyaring daftar santri dan daftar mengajar berdasarkan kelas terpilih', function () {
    $this->seed(AccessControlSeeder::class);

    $proktor = User::factory()->create();
    $proktor->roles()->attach(Role::query()->where('slug', 'proktor')->firstOrFail());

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
