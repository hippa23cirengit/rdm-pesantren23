<?php

use App\Models\User;
use App\Modules\AccessControl\Models\ActivityLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Password;

uses(RefreshDatabase::class);

it('membatasi akses show kata sandi guru hanya untuk pengelola pengguna berizin dan menolak akun superadmin terkunci', function () {
    $this->seed();

    $superadmin = User::query()->where('is_system_superadmin', true)->firstOrFail();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $guru = User::query()->where('email', 'guru@contoh.test')->firstOrFail();

    $this->get('/pengguna/'.$guru->id.'/kata-sandi')->assertRedirect(route('login'));

    $this->actingAs($guru)
        ->getJson('/pengguna/'.$guru->id.'/kata-sandi')
        ->assertForbidden();

    // Proktor / Admin tidak boleh mengintip kata sandi akun Super Admin Utama yang dikunci
    $this->actingAs($proktor)
        ->getJson('/pengguna/'.$superadmin->id.'/kata-sandi')
        ->assertForbidden();
});

it('menyinkronkan encrypted_password di seluruh alur kata sandi dan menampilkannya lewat endpoint aman di tabel pengguna', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();

    // 1. Tambah guru baru dengan sandi khusus
    $this->actingAs($proktor)
        ->post(route('users.store'), [
            'name' => 'Ustadz Sandi Uji',
            'email' => 'sandi.uji@contoh.test',
            'nuptk' => '7777888899990001',
            'password' => 'SandiAwal#2026',
            'password_confirmation' => 'SandiAwal#2026',
            'is_active' => '1',
        ])
        ->assertRedirect(route('users.index'));

    $teacher = User::query()->where('email', 'sandi.uji@contoh.test')->firstOrFail();

    // Halaman daftar guru menampilkan kolom Kata Sandi + tombol lihat tanpa membocorkan plaintext di HTML awal
    $this->actingAs($proktor)
        ->get(route('users.index'))
        ->assertOk()
        ->assertSee('Kata Sandi')
        ->assertSee(route('users.password.reveal', $teacher))
        ->assertDontSee('SandiAwal#2026');

    // Klik ikon mata memanggil endpoint aman -> kembalikan sandi aktif dan catat log
    $this->actingAs($proktor)
        ->getJson(route('users.password.reveal', $teacher))
        ->assertOk()
        ->assertExactJson([
            'status' => 'ok',
            'password' => 'SandiAwal#2026',
        ]);

    expect(ActivityLog::query()->where('description', 'like', '%Ustadz Sandi Uji%')->exists())->toBeTrue();

    // 2. Guru mengubah kata sandinya sendiri -> admin ikut melihat sandi terbaru
    $this->actingAs($teacher)
        ->put(route('profile.password.update'), [
            'current_password' => 'SandiAwal#2026',
            'password' => 'SandiBaruGuru#99',
            'password_confirmation' => 'SandiBaruGuru#99',
        ])
        ->assertRedirect(route('profile.password.edit'));

    $this->actingAs($proktor)
        ->getJson(route('users.password.reveal', $teacher))
        ->assertOk()
        ->assertJsonPath('password', 'SandiBaruGuru#99');

    // 3. Admin mengubah sandi guru lewat Ubah Data
    $this->actingAs($proktor)
        ->put(route('users.update', $teacher), [
            'name' => 'Ustadz Sandi Uji',
            'email' => 'sandi.uji@contoh.test',
            'nuptk' => '7777888899990001',
            'password' => 'SandiAdminReset#77',
            'password_confirmation' => 'SandiAdminReset#77',
            'is_active' => '1',
        ])
        ->assertRedirect(route('users.index'));

    $this->actingAs($proktor)
        ->getJson(route('users.password.reveal', $teacher))
        ->assertOk()
        ->assertJsonPath('password', 'SandiAdminReset#77');

    // 4. Guru reset sandi lewat link token -> encrypted_password tetap sinkron
    $this->post(route('logout'));
    $token = Password::broker()->createToken($teacher);
    $this->post(route('password.update'), [
        'token' => $token,
        'email' => 'sandi.uji@contoh.test',
        'password' => 'SandiResetLink#88',
        'password_confirmation' => 'SandiResetLink#88',
    ])->assertRedirect(route('login'));

    $this->actingAs($proktor)
        ->getJson(route('users.password.reveal', $teacher))
        ->assertOk()
        ->assertJsonPath('password', 'SandiResetLink#88');

    // 5. Akun lama tanpa encrypted_password menampilkan status unavailable yang informatif
    $legacyUser = User::factory()->create(['encrypted_password' => null]);
    $this->actingAs($proktor)
        ->getJson(route('users.password.reveal', $legacyUser))
        ->assertOk()
        ->assertJsonPath('status', 'unavailable');
});

it('merender URL reveal kata sandi langsung di x-data halaman pengguna tanpa memakai $el.dataset pada tombol anak', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $guru = User::query()->where('email', 'guru@contoh.test')->firstOrFail();
    $expectedUrl = route('users.password.reveal', $guru);

    $this->actingAs($proktor)
        ->get(route('users.index'))
        ->assertOk()
        ->assertSee("revealUrl: '{$expectedUrl}'", false)
        ->assertSee('fetch(this.revealUrl,', false)
        ->assertDontSee('$el.dataset.revealUrl', false);
});
