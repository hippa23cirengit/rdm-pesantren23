<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('memasang modal konfirmasi global daisyUI dan tidak menyisakan dialog confirm native browser', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $guru = User::query()->where('email', 'guru@contoh.test')->firstOrFail();

    $this->actingAs($proktor)
        ->get(route('students.index'))
        ->assertOk()
        ->assertSee('id="rdm-confirm-dialog"', false)
        ->assertSee('data-confirm=', false)
        ->assertDontSee('onsubmit="return confirm(', false);

    $this->actingAs($guru)
        ->get(route('grading.sumatif', ['mapel' => 'FQH', 'kelas' => 'VII A']))
        ->assertOk()
        ->assertSee('id="rdm-confirm-dialog"', false)
        ->assertSee('data-confirm-target=', false)
        ->assertDontSee('if (confirm(', false);
});
