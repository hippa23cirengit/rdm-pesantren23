<?php

use App\Models\User;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Students\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('hanya menampilkan nomor halaman di footer cetakan rapor tanpa teks identitas tambahan', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $c7a = Classroom::query()->where('name', 'VII A')->firstOrFail();
    $ahmad = Student::query()->where('nis', '2025001')->firstOrFail();
    $legacyFooterText = strtoupper($ahmad->name).' _ '.($ahmad->nisn ?? $ahmad->nis);

    $this->actingAs($proktor)
        ->get(route('report-cards.print.student', $ahmad))
        ->assertOk()
        ->assertDontSee($legacyFooterText)
        ->assertSee('Halaman 1')
        ->assertSee('Halaman 2');

    $this->actingAs($proktor)
        ->get(route('report-cards.print.scores', [$c7a, 'santri' => $ahmad->id]))
        ->assertOk()
        ->assertDontSee($legacyFooterText)
        ->assertSee('Halaman 1');

    $this->actingAs($proktor)
        ->get(route('report-cards.print.biodata', [$c7a, 'santri' => $ahmad->id]))
        ->assertOk()
        ->assertDontSee($legacyFooterText)
        ->assertSee('Halaman 1');

    $this->actingAs($proktor)
        ->get(route('report-cards.print.recap', $ahmad))
        ->assertOk()
        ->assertDontSee($legacyFooterText)
        ->assertSee('Halaman 1');

    $this->actingAs($proktor)
        ->get(route('report-cards.print.attachment', $ahmad))
        ->assertOk()
        ->assertDontSee($legacyFooterText)
        ->assertSee('Halaman 1')
        ->assertSee('Halaman 2')
        ->assertSee('Halaman 3');
});
