<?php

use App\Models\User;
use App\Modules\AccessControl\Models\Role;
use Database\Seeders\AccessControlSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

it('mengisi peran dan izin dasar secara idempoten melalui seeder', function () {
    $this->seed(AccessControlSeeder::class);
    $this->seed(AccessControlSeeder::class);

    expect(Role::query()->count())->toBe(7);
    expect(Role::query()->where('slug', 'superadmin')->exists())->toBeTrue();
    expect(Role::query()->where('slug', 'admin')->exists())->toBeTrue();
    expect(Role::query()->where('slug', 'proktor')->exists())->toBeTrue();
    expect(Role::query()->where('slug', 'guru_mapel')->exists())->toBeTrue();
    expect(Role::query()->where('slug', 'wali_kelas')->exists())->toBeTrue();
    expect(Role::query()->where('slug', 'pembina_ekskul')->exists())->toBeTrue();
    expect(Role::query()->where('slug', 'mudir')->exists())->toBeTrue();

    $superPermissions = Role::query()->where('slug', 'superadmin')->firstOrFail()->permissions()->pluck('slug')->sort()->values()->all();
    $adminPermissions = Role::query()->where('slug', 'admin')->firstOrFail()->permissions()->pluck('slug')->sort()->values()->all();

    expect($adminPermissions)->toBe($superPermissions);
});

it('menggabungkan izin granular dari multi-peran pengguna melalui Gate', function () {
    $this->seed(AccessControlSeeder::class);

    $user = User::factory()->create();
    $roles = Role::query()->whereIn('slug', ['guru_mapel', 'wali_kelas'])->pluck('id');
    $user->roles()->attach($roles);

    expect($user->hasPermission('grading.scores.input'))->toBeTrue();
    expect($user->hasPermission('homeroom.notes.edit'))->toBeTrue();
    expect($user->hasPermission('academic.settings.manage'))->toBeFalse();

    expect(Gate::forUser($user)->allows('grading.scores.input'))->toBeTrue();
    expect(Gate::forUser($user)->allows('homeroom.notes.edit'))->toBeTrue();
    expect(Gate::forUser($user)->allows('academic.settings.manage'))->toBeFalse();
});

it('menolak seluruh izin jika status akun pengguna nonaktif', function () {
    $this->seed(AccessControlSeeder::class);

    $user = User::factory()->inactive()->create();
    $proktorRole = Role::query()->where('slug', 'proktor')->firstOrFail();
    $user->roles()->attach($proktorRole);

    expect($user->hasPermission('access_control.users.manage'))->toBeFalse();
    expect(Gate::forUser($user)->allows('access_control.users.manage'))->toBeFalse();
});

it('menormalisasi string kosong nuptk dan nik menjadi null agar tidak bentrok unik', function () {
    $guruSatu = User::factory()->create(['nuptk' => '   ', 'nik' => '']);
    $guruDua = User::factory()->create(['nuptk' => '', 'nik' => null]);

    expect($guruSatu->nuptk)->toBeNull();
    expect($guruSatu->nik)->toBeNull();
    expect($guruDua->nuptk)->toBeNull();
    expect($guruDua->nik)->toBeNull();
});
