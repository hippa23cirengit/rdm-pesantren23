<?php

use App\Models\User;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\SchoolProfile;
use App\Modules\Academic\Models\Subject;
use App\Modules\AccessControl\Actions\CreateUserAction;
use App\Modules\AccessControl\Models\Role;
use App\Modules\Homeroom\Models\Extracurricular;
use App\Shared\Support\XlsxWorkbook;
use Database\Seeders\AccessControlSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('mengunci dan melindungi super admin dengan npsn dan email kustom non-persis23', function () {
    $this->seed();

    $adminRole = Role::query()->where('slug', 'admin')->firstOrFail();
    $superadminRole = Role::query()->where('slug', 'superadmin')->firstOrFail();

    // Buat Super Admin kustom sekolah pembeli (bukan 121232040168)
    $customSuperadmin = User::factory()->create([
        'name' => 'Super Admin MTs Harapan Bangsa',
        'email' => 'admin@mtsharapan.sch.id',
        'nuptk' => '20288888',
        'nik' => null,
        'is_active' => true,
        'is_system_superadmin' => true,
    ]);
    $customSuperadmin->roles()->sync([$superadminRole->id]);

    $regularAdmin = User::factory()->create(['is_active' => true]);
    $regularAdmin->roles()->sync([$adminRole->id]);

    expect($customSuperadmin->isLockedSuperAdmin())->toBeTrue()
        ->and(User::query()->assignableAsTeacher()->pluck('id')->all())->not->toContain($customSuperadmin->id);

    // Admin biasa ditolak mengubah email/NUPTK/password/status Super Admin kustom
    $this->actingAs($regularAdmin)
        ->from(route('users.edit', $customSuperadmin))
        ->put(route('users.update', $customSuperadmin), [
            'name' => 'Ubah Nama Boleh',
            'email' => 'bajakan@contoh.test',
            'nuptk' => '99999999',
            'is_active' => '0',
        ])
        ->assertSessionHasErrors('login');

    // Super Admin kustom tidak dapat ditugaskan sebagai wali kelas, guru mapel, atau pembina ekskul
    $c7a = Classroom::query()->where('name', 'VII A')->firstOrFail();
    $fqh = Subject::query()->where('code', 'FQH')->firstOrFail();
    $pramuka = Extracurricular::query()->where('name', 'Pramuka')->firstOrFail();

    $this->actingAs($regularAdmin)
        ->put(route('academic.classrooms.homerooms.update'), [
            'homerooms' => [$c7a->id => $customSuperadmin->id],
        ])
        ->assertSessionHasErrors("homerooms.{$c7a->id}");

    $this->actingAs($regularAdmin)
        ->put(route('academic.assignments.update'), [
            'classroom_id' => $c7a->id,
            'teachers' => [$fqh->id => $customSuperadmin->id],
        ])
        ->assertSessionHasErrors("teachers.{$fqh->id}");

    $this->actingAs($regularAdmin)
        ->put(route('homeroom.extracurriculars.update', $pramuka), [
            'name' => $pramuka->name,
            'coordinator_id' => $customSuperadmin->id,
        ])
        ->assertSessionHasErrors('coordinator_id');
});

it('menggunakan kata sandi bawaan netral dan mendukung kustomisasi sandi bawaan per sekolah saat tambah atau impor guru', function () {
    $this->seed(AccessControlSeeder::class);

    $proktor = User::factory()->create(['is_active' => true]);
    $proktor->roles()->attach(Role::query()->where('slug', 'proktor')->firstOrFail());

    // Tanpa konfigurasi khusus, memakai sandi bawaan netral (bukan MTspersis23)
    expect(User::DEFAULT_PASSWORD)->not->toContain('persis')
        ->and(User::DEFAULT_PASSWORD)->not->toContain('Persis');

    $defaultCreated = app(CreateUserAction::class)->execute([
        'name' => 'Guru Netral',
        'email' => 'netral@contoh.test',
        'nuptk' => null,
        'nik' => null,
        'password' => null,
        'is_active' => true,
    ]);
    expect(Hash::check(User::DEFAULT_PASSWORD, $defaultCreated->password))->toBeTrue();

    // Saat sekolah mengatur kata sandi bawaan kustom di profil lembaga
    SchoolProfile::query()->create([
        'name' => 'MTs Harapan Bangsa',
        'default_user_password' => 'Harapan@2026',
    ]);

    $customCreated = app(CreateUserAction::class)->execute([
        'name' => 'Guru Kustom',
        'email' => 'kustom@contoh.test',
        'nuptk' => null,
        'nik' => null,
        'password' => null,
        'is_active' => true,
    ]);
    expect(Hash::check('Harapan@2026', $customCreated->password))->toBeTrue();

    // Impor Excel juga mengikuti kata sandi bawaan kustom sekolah
    $xlsxPath = tempnam(sys_get_temp_dir(), 'usr').'.xlsx';
    file_put_contents($xlsxPath, '');
    $response = XlsxWorkbook::download(
        filename: 'u.xlsx',
        title: 'TEST',
        subtitle: 'SUB',
        headers: ['Nama Lengkap *', 'Alamat Email *', 'NUPTK', 'NIK', 'Status Aktif (YA/TIDAK)'],
        rows: [['Guru Impor', 'impor.kustom@contoh.test', '880011223344', '', 'YA']],
    );
    ob_start();
    $response->sendContent();
    file_put_contents($xlsxPath, ob_get_clean());

    $upload = new UploadedFile($xlsxPath, 'guru-kustom.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);

    $this->actingAs($proktor)
        ->post(route('users.import'), ['excel_file' => $upload])
        ->assertRedirect(route('users.index'));

    $imported = User::query()->where('email', 'impor.kustom@contoh.test')->firstOrFail();
    expect(Hash::check('Harapan@2026', $imported->password))->toBeTrue();

    @unlink($xlsxPath);
});
