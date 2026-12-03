<?php

use App\Models\User;
use App\Modules\AccessControl\Models\ActivityLog;
use App\Modules\Students\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

uses(RefreshDatabase::class);

it('mencatat aktivitas login ke database dan menampilkan riwayat penugasan pada detail pengguna', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $guru = User::query()->where('email', 'guru@contoh.test')->firstOrFail();

    $this->post(route('login.store'), [
        'login' => $guru->email,
        'password' => User::DEFAULT_PASSWORD,
    ])->assertRedirect(route('dashboard'));

    expect(ActivityLog::query()
        ->where('user_id', $guru->id)
        ->where('description', 'Masuk ke dalam aplikasi')
        ->exists())->toBeTrue();

    $this->actingAs($proktor)
        ->get(route('users.show', $guru))
        ->assertOk()
        ->assertSee('Ringkasan Penugasan Aktif')
        ->assertSee('VII A')
        ->assertSee('Pramuka')
        ->assertSee('Fiqih');
});

it('membuat cadangan .rdm, mengunduhnya, dan memulihkan data melalui restore', function () {
    $this->seed();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();

    $backupDir = storage_path('app/backups');
    $beforeFiles = File::isDirectory($backupDir) ? collect(File::files($backupDir))->map->getFilename()->all() : [];

    $this->actingAs($proktor)
        ->post(route('access-control.backup.store'))
        ->assertRedirect(route('access-control.backup'));

    $afterFiles = collect(File::files($backupDir))->map->getFilename()->all();
    $createdFiles = array_values(array_diff($afterFiles, $beforeFiles));
    expect($createdFiles)->not->toBeEmpty();

    $backupFilename = $createdFiles[0];
    $backupPath = $backupDir.DIRECTORY_SEPARATOR.$backupFilename;

    $download = $this->actingAs($proktor)
        ->get(route('access-control.backup.download', $backupFilename));
    $download->assertOk();

    // Ubah data santri lalu pulihkan dari file backup
    Student::query()->where('nis', '2025001')->update(['name' => 'Nama Sebelum Restore']);
    expect(Student::query()->where('nis', '2025001')->value('name'))->toBe('Nama Sebelum Restore');

    $upload = new UploadedFile($backupPath, $backupFilename, 'application/json', null, true);

    $this->actingAs($proktor)
        ->post(route('access-control.backup.restore'), [
            'backup_file' => $upload,
        ])
        ->assertRedirect(route('access-control.backup'));

    expect(Student::query()->where('nis', '2025001')->value('name'))->toBe('Ahmad Fulan');

    // Bersihkan file backup uji agar workspace bersih
    File::delete($backupPath);
});
