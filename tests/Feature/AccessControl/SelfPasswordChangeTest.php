<?php

use App\Models\User;
use App\Modules\AccessControl\Models\ActivityLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('mewajibkan autentikasi untuk mengakses halaman ubah kata sandi', function () {
    $this->get('/profil/kata-sandi')->assertRedirect(route('login'));
    $this->put('/profil/kata-sandi', [])->assertRedirect(route('login'));
});

it('mengizinkan guru maupun super admin mengganti kata sandi secara mandiri', function () {
    $this->seed();

    $guru = User::query()->where('email', 'guru@contoh.test')->firstOrFail();
    $superadmin = User::query()->where('nuptk', User::SUPERADMIN_NUPTK)->firstOrFail();

    $this->actingAs($guru)
        ->get(route('profile.password.edit'))
        ->assertOk()
        ->assertSee('Ubah Kata Sandi')
        ->assertSee('Kata Sandi Saat Ini')
        ->assertSee('Kata Sandi Baru');

    $this->actingAs($guru)
        ->put(route('profile.password.update'), [
            'current_password' => User::DEFAULT_PASSWORD,
            'password' => 'SandiBaruGuru#2026',
            'password_confirmation' => 'SandiBaruGuru#2026',
        ])
        ->assertRedirect(route('profile.password.edit'))
        ->assertSessionHas('status');

    $guru->refresh();
    expect(Hash::check('SandiBaruGuru#2026', $guru->password))->toBeTrue()
        ->and(ActivityLog::query()
            ->where('user_id', $guru->id)
            ->where('description', 'Mengubah kata sandi akun secara mandiri')
            ->exists())->toBeTrue();

    // Verifikasi Super Admin juga bisa memperbarui kata sandi miliknya sendiri dengan verifikasi sandi lama
    $this->actingAs($superadmin)
        ->put(route('profile.password.update'), [
            'current_password' => User::DEFAULT_PASSWORD,
            'password' => 'SandiSuperAdmin#2026',
            'password_confirmation' => 'SandiSuperAdmin#2026',
        ])
        ->assertRedirect(route('profile.password.edit'))
        ->assertSessionHas('status');

    expect(Hash::check('SandiSuperAdmin#2026', $superadmin->fresh()->password))->toBeTrue();
});

it('menolak perubahan kata sandi bila kata sandi lama salah, terlalu pendek, sama dengan lama, atau konfirmasi tidak cocok', function () {
    $this->seed();

    $guru = User::query()->where('email', 'guru@contoh.test')->firstOrFail();

    $this->actingAs($guru)
        ->from(route('profile.password.edit'))
        ->put(route('profile.password.update'), [
            'current_password' => 'salah-total',
            'password' => 'SandiBaruGuru#2026',
            'password_confirmation' => 'SandiBaruGuru#2026',
        ])
        ->assertRedirect(route('profile.password.edit'))
        ->assertSessionHasErrors('current_password');

    $this->actingAs($guru)
        ->from(route('profile.password.edit'))
        ->put(route('profile.password.update'), [
            'current_password' => User::DEFAULT_PASSWORD,
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
        ])
        ->assertRedirect(route('profile.password.edit'))
        ->assertSessionHasErrors('password');

    $this->actingAs($guru)
        ->from(route('profile.password.edit'))
        ->put(route('profile.password.update'), [
            'current_password' => User::DEFAULT_PASSWORD,
            'password' => User::DEFAULT_PASSWORD,
            'password_confirmation' => User::DEFAULT_PASSWORD,
        ])
        ->assertRedirect(route('profile.password.edit'))
        ->assertSessionHasErrors('password');

    $this->actingAs($guru)
        ->from(route('profile.password.edit'))
        ->put(route('profile.password.update'), [
            'current_password' => User::DEFAULT_PASSWORD,
            'password' => 'SandiBaruGuru#2026',
            'password_confirmation' => 'TidakCocok#2026',
        ])
        ->assertRedirect(route('profile.password.edit'))
        ->assertSessionHasErrors('password');

    expect(Hash::check(User::DEFAULT_PASSWORD, $guru->fresh()->password))->toBeTrue();
});
