<?php

use App\Models\User;
use App\Modules\AccessControl\Models\Role;
use Database\Seeders\AccessControlSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('mengarahkan tamu dari beranda ke halaman masuk', function () {
    $this->get('/')->assertRedirect(route('login'));
    $this->get('/beranda')->assertRedirect(route('login'));
});

it('menampilkan halaman masuk dengan label berbahasa Indonesia', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Email, NUPTK, NIK, atau NPSN')
        ->assertSee('Kata Sandi')
        ->assertSee('Lupa kata sandi?');
});

it('mengizinkan superadmin masuk menggunakan NPSN sekolah dan sandi bawaan', function () {
    $this->seed();

    $response = $this->post(route('login.store'), [
        'login' => '121232040168',
        'password' => User::DEFAULT_PASSWORD,
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticated();
    expect(auth()->user()?->email)->toBe('superadmin@contoh.test');
});

it('mengizinkan guru fresh graduate tanpa NUPTK atau NIK masuk menggunakan email', function () {
    $user = User::factory()->create([
        'email' => 'guru.baru@contoh.test',
        'nuptk' => null,
        'nik' => null,
        'password' => 'rahasia123',
    ]);

    $response = $this->post(route('login.store'), [
        'login' => 'guru.baru@contoh.test',
        'password' => 'rahasia123',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);
});

it('mengizinkan pengguna masuk menggunakan NUPTK', function () {
    $user = User::factory()->create([
        'nuptk' => '1234567890123456',
        'password' => 'rahasia123',
    ]);

    $response = $this->post(route('login.store'), [
        'login' => '1234567890123456',
        'password' => 'rahasia123',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);
});

it('mengizinkan pengguna masuk menggunakan NIK', function () {
    $user = User::factory()->create([
        'nik' => '3204010101900001',
        'password' => 'rahasia123',
    ]);

    $response = $this->post(route('login.store'), [
        'login' => '3204010101900001',
        'password' => 'rahasia123',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);
});

it('menolak akun nonaktif meskipun kredensial benar', function () {
    User::factory()->inactive()->create([
        'nuptk' => '9999888877776666',
        'password' => 'rahasia123',
    ]);

    $response = $this->from(route('login'))->post(route('login.store'), [
        'login' => '9999888877776666',
        'password' => 'rahasia123',
    ]);

    $response->assertRedirect(route('login'));
    $response->assertSessionHasErrors('login');
    $this->assertGuest();
});

it('menolak kata sandi salah dan membatasi percobaan berulang', function () {
    User::factory()->create([
        'email' => 'uji.rate@contoh.test',
        'password' => 'rahasia123',
    ]);

    for ($i = 0; $i < 5; $i++) {
        $this->from(route('login'))->post(route('login.store'), [
            'login' => 'uji.rate@contoh.test',
            'password' => 'salah-terus',
        ])->assertSessionHasErrors('login');
    }

    $blocked = $this->from(route('login'))->post(route('login.store'), [
        'login' => 'uji.rate@contoh.test',
        'password' => 'rahasia123',
    ]);

    $blocked->assertSessionHasErrors('login');
    $this->assertGuest();
});

it('menampilkan menu beranda sesuai izin granular pengguna yang masuk', function () {
    $this->seed(AccessControlSeeder::class);

    $guru = User::factory()->create();
    $guruRole = Role::query()->where('slug', 'guru_mapel')->firstOrFail();
    $guru->roles()->attach($guruRole);

    $this->actingAs($guru)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Input Nilai Mapel')
        ->assertDontSee('Pengaturan Akademik');
});

it('mengeluarkan sesi pengguna saat tombol keluar dikirim', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});
