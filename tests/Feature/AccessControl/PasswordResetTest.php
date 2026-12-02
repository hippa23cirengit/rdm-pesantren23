<?php

use App\Models\User;
use App\Modules\AccessControl\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

uses(RefreshDatabase::class);

it('menampilkan halaman permintaan reset kata sandi', function () {
    $this->get(route('password.request'))
        ->assertOk()
        ->assertSee('Lupa Kata Sandi')
        ->assertSee('Alamat Email');
});

it('mengirim tautan reset kata sandi ke email terdaftar', function () {
    Notification::fake();

    $user = User::factory()->create([
        'email' => 'guru.lupa@contoh.test',
    ]);

    $response = $this->from(route('password.request'))
        ->post(route('password.email'), [
            'email' => 'guru.lupa@contoh.test',
        ]);

    $response->assertRedirect(route('password.request'));
    $response->assertSessionHas('status');

    Notification::assertSentTo($user, ResetPasswordNotification::class);
});

it('mengatur ulang kata sandi menggunakan token yang valid', function () {
    $user = User::factory()->create([
        'email' => 'reset.valid@contoh.test',
        'password' => 'sandi-lama',
    ]);

    $token = Password::broker()->createToken($user);

    $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
        ->assertOk()
        ->assertSee('Atur Ulang Kata Sandi');

    $response = $this->post(route('password.update'), [
        'token' => $token,
        'email' => 'reset.valid@contoh.test',
        'password' => 'sandi-baru-123',
        'password_confirmation' => 'sandi-baru-123',
    ]);

    $response->assertRedirect(route('login'));
    $response->assertSessionHas('status');

    $user->refresh();
    expect(Hash::check('sandi-baru-123', $user->password))->toBeTrue();
});

it('menolak reset kata sandi jika token tidak valid', function () {
    User::factory()->create([
        'email' => 'reset.invalid@contoh.test',
    ]);

    $response = $this->from(route('password.reset', ['token' => 'token-palsu', 'email' => 'reset.invalid@contoh.test']))
        ->post(route('password.update'), [
            'token' => 'token-palsu',
            'email' => 'reset.invalid@contoh.test',
            'password' => 'sandi-baru-123',
            'password_confirmation' => 'sandi-baru-123',
        ]);

    $response->assertSessionHasErrors('email');
});
