<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('menampilkan notifikasi status flash sebagai toast melayang pojok kanan atas tanpa duplikasi inline di halaman admin', function () {
    $this->seed();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();

    $message = 'Impor Excel selesai: 1 akun baru ditambahkan dan 0 akun diperbarui.';

    $response = $this->actingAs($proktor)
        ->withSession(['status' => $message])
        ->get(route('users.index'))
        ->assertOk();

    $html = $response->getContent();

    expect($html)->toContain('data-rdm-toast-stack')
        ->and($html)->toContain('toast-top toast-end')
        ->and($html)->toContain('data-rdm-toast-item')
        ->and(substr_count((string) $html, $message))->toBe(1);
});

it('menampilkan pesan error validasi sebagai toast error global tanpa duplikasi inline', function () {
    $this->seed();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();

    $response = $this->actingAs($proktor)
        ->from(route('academic.subjects'))
        ->post(route('academic.subjects.store'), [
            'code' => '',
            'name' => '',
        ]);

    $response->assertRedirect(route('academic.subjects'));

    $page = $this->actingAs($proktor)
        ->get(route('academic.subjects'))
        ->assertOk();

    $html = (string) $page->getContent();

    expect($html)->toContain('data-rdm-toast-stack')
        ->and($html)->toContain('data-toast-variant="error"')
        ->and(substr_count($html, 'Kode mata pelajaran wajib diisi.'))->toBe(1);
});

it('menampilkan notifikasi status sebagai toast melayang pada halaman login tamu', function () {
    User::factory()->create();
    $message = 'Sandi berhasil diperbarui. Silakan masuk kembali.';

    $response = $this->withSession(['status' => $message])
        ->get(route('login'))
        ->assertOk();

    $html = (string) $response->getContent();

    expect($html)->toContain('data-rdm-toast-stack')
        ->and($html)->toContain('toast-top toast-end')
        ->and(substr_count($html, $message))->toBe(1);
});
