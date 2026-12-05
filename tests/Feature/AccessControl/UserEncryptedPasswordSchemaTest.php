<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

it('menyimpan encrypted_password terenkripsi pada tabel users dan menyembunyikannya dari serialisasi', function () {
    expect(Schema::hasColumn('users', 'encrypted_password'))->toBeTrue();

    $user = User::factory()->create([
        'password' => 'SandiUji#2026',
        'encrypted_password' => 'SandiUji#2026',
    ]);

    $rawStored = DB::table('users')->where('id', $user->id)->value('encrypted_password');

    expect($rawStored)->toBeString()
        ->and($rawStored)->not->toBe('SandiUji#2026')
        ->and($user->fresh()->encrypted_password)->toBe('SandiUji#2026')
        ->and(array_key_exists('encrypted_password', $user->toArray()))->toBeFalse();
});
