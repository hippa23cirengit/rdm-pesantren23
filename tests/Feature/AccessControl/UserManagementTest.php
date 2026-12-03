<?php

use App\Models\User;
use App\Modules\AccessControl\Models\Role;
use Database\Seeders\AccessControlSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('menolak tamu dan pengguna tanpa izin mengelola data guru dan akun serta peran admin', function () {
    $this->seed(AccessControlSeeder::class);

    $target = User::factory()->create();

    $this->get(route('users.index'))->assertRedirect(route('login'));
    $this->post(route('users.store'), [])->assertRedirect(route('login'));
    $this->put(route('access-control.roles.update'), [])->assertRedirect(route('login'));

    $guru = User::factory()->create();
    $guru->roles()->attach(Role::query()->where('slug', 'guru_mapel')->firstOrFail());

    $this->actingAs($guru)->get(route('users.index'))->assertForbidden();
    $this->actingAs($guru)->post(route('users.store'), [])->assertForbidden();
    $this->actingAs($guru)->get(route('users.edit', $target))->assertForbidden();
    $this->actingAs($guru)->put(route('users.update', $target), [])->assertForbidden();
    $this->actingAs($guru)->patch(route('users.toggle-status', $target))->assertForbidden();
    $this->actingAs($guru)->put(route('access-control.roles.update'), [])->assertForbidden();
});

it('menyaring daftar guru dan akun berdasarkan kata kunci nama, email, atau nuptk', function () {
    $this->seed(AccessControlSeeder::class);

    $proktor = User::factory()->create(['name' => 'Proktor Utama']);
    $proktor->roles()->attach(Role::query()->where('slug', 'proktor')->firstOrFail());

    User::factory()->create([
        'name' => 'Ustadz Ahmad Fulan',
        'email' => 'ahmad@contoh.test',
        'nuptk' => '1111222233334444',
    ]);
    User::factory()->create([
        'name' => 'Ustadzah Fatimah Fulanah',
        'email' => 'fatimah@contoh.test',
        'nuptk' => '5555666677778888',
    ]);

    $this->actingAs($proktor)
        ->get(route('users.index', ['q' => '1111222233334444']))
        ->assertOk()
        ->assertSee('Ustadz Ahmad Fulan')
        ->assertDontSee('Ustadzah Fatimah Fulanah');
});

it('mengizinkan proktor menambah akun guru baru tanpa checkbox peran dengan sandi khusus atau bawaan', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();

    $this->actingAs($proktor)->post(route('users.store'), [
        'name' => 'Guru Baru Fulan',
        'email' => 'guru.baru@contoh.test',
        'nuptk' => '   ',
        'nik' => '',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
        'is_active' => '1',
    ])
        ->assertRedirect(route('users.index'))
        ->assertSessionHas('status');

    $created = User::query()->where('email', 'guru.baru@contoh.test')->firstOrFail();
    expect($created->name)->toBe('Guru Baru Fulan')
        ->and($created->nuptk)->toBeNull()
        ->and($created->nik)->toBeNull()
        ->and($created->is_active)->toBeTrue()
        ->and(Hash::check('rahasia123', $created->password))->toBeTrue();

    $this->actingAs($proktor)->post(route('users.store'), [
        'name' => 'Ustadz Bawaan Fulan',
        'email' => 'bawaan@contoh.test',
        'nuptk' => '',
        'nik' => '',
        'password' => '',
        'password_confirmation' => '',
        'is_active' => '1',
    ])->assertRedirect(route('users.index'));

    $defaultUser = User::query()->where('email', 'bawaan@contoh.test')->firstOrFail();
    expect(Hash::check('123456@MTspersis23', $defaultUser->password))->toBeTrue();
});

it('memvalidasi duplikasi email, nuptk, nik dan panjang sandi saat tambah akun', function () {
    $this->seed(AccessControlSeeder::class);

    $proktor = User::factory()->create();
    $proktor->roles()->attach(Role::query()->where('slug', 'proktor')->firstOrFail());

    User::factory()->create([
        'email' => 'terpakai@contoh.test',
        'nuptk' => '1234567890123456',
        'nik' => '3204010101900001',
    ]);

    $response = $this->actingAs($proktor)
        ->from(route('users.index'))
        ->post(route('users.store'), [
            'name' => 'Duplikat',
            'email' => 'terpakai@contoh.test',
            'nuptk' => '1234567890123456',
            'nik' => '3204010101900001',
            'password' => 'pendek',
            'password_confirmation' => 'beda',
        ]);

    $response->assertRedirect(route('users.index'));
    $response->assertSessionHasErrors(['email', 'nuptk', 'nik', 'password']);
});

it('memperbarui biodata pengguna tanpa menghapus penugasan peran aktifnya', function () {
    $this->seed(AccessControlSeeder::class);

    $proktor = User::factory()->create();
    $proktor->roles()->attach(Role::query()->where('slug', 'proktor')->firstOrFail());

    $target = User::factory()->create([
        'name' => 'Nama Awal',
        'email' => 'ubah@contoh.test',
        'password' => 'sandi-lama-123',
    ]);
    $guruRole = Role::query()->where('slug', 'guru_mapel')->firstOrFail();
    $walasRole = Role::query()->where('slug', 'wali_kelas')->firstOrFail();
    $target->roles()->attach([$guruRole->id, $walasRole->id]);

    $this->actingAs($proktor)
        ->get(route('users.edit', $target))
        ->assertOk()
        ->assertSee('Ubah Data Guru & Akun')
        ->assertDontSee('Peran Pengguna');

    $this->actingAs($proktor)->put(route('users.update', $target), [
        'name' => 'Nama Diperbarui',
        'email' => 'ubah@contoh.test',
        'nuptk' => '7777888899990000',
        'nik' => '3204010101900099',
        'password' => '',
        'password_confirmation' => '',
        'is_active' => '1',
    ])
        ->assertRedirect(route('users.index'))
        ->assertSessionHas('status');

    $target->refresh();
    expect($target->name)->toBe('Nama Diperbarui')
        ->and($target->nuptk)->toBe('7777888899990000')
        ->and($target->nik)->toBe('3204010101900099')
        ->and(Hash::check('sandi-lama-123', $target->password))->toBeTrue()
        ->and($target->hasPermission('grading.scores.input'))->toBeTrue()
        ->and($target->hasPermission('homeroom.notes.edit'))->toBeTrue();
});

it('mengatur peran admin dan mudir lewat halaman Kelola Admin & Peran tanpa menghilangkan peran akademik', function () {
    $this->seed(AccessControlSeeder::class);

    $superadminRole = Role::query()->where('slug', 'superadmin')->firstOrFail();
    $proktorRole = Role::query()->where('slug', 'proktor')->firstOrFail();
    $mudirRole = Role::query()->where('slug', 'mudir')->firstOrFail();
    $guruRole = Role::query()->where('slug', 'guru_mapel')->firstOrFail();

    $admin = User::factory()->create(['is_active' => true]);
    $admin->roles()->attach($superadminRole->id);

    $guru = User::factory()->create(['is_active' => true]);
    $guru->roles()->attach($guruRole->id);

    // Tolak mencabut hak admin akun sendiri
    $this->actingAs($admin)
        ->from(route('access-control.roles'))
        ->put(route('access-control.roles.update'), [
            'assignments' => [
                $guru->id => [$proktorRole->id],
            ],
        ])
        ->assertSessionHasErrors('assignments');

    // Tetapkan guru sebagai Proktor + Mudir, pastikan peran guru_mapel tetap terjaga
    $this->actingAs($admin)
        ->put(route('access-control.roles.update'), [
            'assignments' => [
                $admin->id => [$superadminRole->id],
                $guru->id => [$proktorRole->id, $mudirRole->id],
            ],
        ])
        ->assertRedirect(route('access-control.roles'))
        ->assertSessionHas('status');

    $guru->refresh();
    expect($guru->hasPermission('grading.scores.input'))->toBeTrue()
        ->and($guru->hasPermission('access_control.users.manage'))->toBeTrue()
        ->and($guru->hasPermission('report_cards.ledger.view'))->toBeTrue();
});

it('mengizinkan proktor menonaktifkan akun lain tetapi menolak menonaktifkan akun sendiri', function () {
    $this->seed(AccessControlSeeder::class);

    $proktor = User::factory()->create(['is_active' => true]);
    $proktor->roles()->attach(Role::query()->where('slug', 'proktor')->firstOrFail());

    $target = User::factory()->create(['is_active' => true]);

    $this->actingAs($proktor)
        ->patch(route('users.toggle-status', $target))
        ->assertRedirect(route('users.index'))
        ->assertSessionHas('status');

    expect($target->fresh()->is_active)->toBeFalse();

    $this->actingAs($proktor)
        ->from(route('users.index'))
        ->patch(route('users.toggle-status', $proktor))
        ->assertRedirect(route('users.index'))
        ->assertSessionHasErrors('status');

    expect($proktor->fresh()->is_active)->toBeTrue();
});

it('menampilkan halaman detail informasi akun secara read-only untuk proktor', function () {
    $this->seed(AccessControlSeeder::class);

    $proktor = User::factory()->create();
    $proktor->roles()->attach(Role::query()->where('slug', 'proktor')->firstOrFail());

    $target = User::factory()->create([
        'name' => 'Ustadz Detail Fulan',
        'email' => 'detail@contoh.test',
        'nuptk' => '4444555566667777',
        'nik' => '3204010101900055',
    ]);
    $target->roles()->attach(Role::query()->whereIn('slug', ['guru_mapel', 'wali_kelas'])->pluck('id'));

    $this->get(route('users.show', $target))->assertRedirect(route('login'));

    $guru = User::factory()->create();
    $guru->roles()->attach(Role::query()->where('slug', 'guru_mapel')->firstOrFail());
    $this->actingAs($guru)->get(route('users.show', $target))->assertForbidden();

    $this->actingAs($proktor)
        ->get(route('users.index'))
        ->assertOk()
        ->assertSee('Lihat Detail');

    $this->actingAs($proktor)
        ->get(route('users.show', $target))
        ->assertOk()
        ->assertSee('Detail Akun Guru & Staf')
        ->assertSee('Ustadz Detail Fulan')
        ->assertSee('detail@contoh.test')
        ->assertSee('4444555566667777')
        ->assertSee('3204010101900055')
        ->assertSee('Guru Mata Pelajaran')
        ->assertSee('Wali Kelas')
        ->assertSee('grading.scores.input')
        ->assertSee('homeroom.notes.edit');
});
