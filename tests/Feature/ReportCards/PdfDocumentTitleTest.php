<?php

use App\Models\User;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\ReportCards\Support\PdfDocumentTitle;
use App\Modules\Students\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('menghasilkan judul dokumen PDF sesuai nama siswa untuk cetak per siswa dan nama kelas untuk cetak massal', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $period = AcademicPeriod::active();
    $c7a = Classroom::query()->where('name', 'VII A')->firstOrFail();
    $ahmad = Student::query()->where('nis', '2025001')->firstOrFail();

    $expectedPeriod = str_replace('/', '-', (string) $period->academic_year).' '.ucfirst((string) $period->semester);

    $this->actingAs($proktor)
        ->get(route('report-cards.print.student', $ahmad))
        ->assertOk()
        ->assertSee("<title>Rapor - {$ahmad->name} - {$c7a->name} - {$expectedPeriod}</title>", false);

    $this->actingAs($proktor)
        ->get(route('report-cards.print.scores', [$c7a, 'santri' => $ahmad->id]))
        ->assertOk()
        ->assertSee("<title>Nilai Rapor - {$ahmad->name} - {$c7a->name} - {$expectedPeriod}</title>", false);

    $this->actingAs($proktor)
        ->get(route('report-cards.print.covers', [$c7a, 'santri' => $ahmad->id]))
        ->assertOk()
        ->assertSee("<title>Sampul Rapor - {$ahmad->name} - {$c7a->name}</title>", false);

    $this->actingAs($proktor)
        ->get(route('report-cards.print.biodata', [$c7a, 'santri' => $ahmad->id]))
        ->assertOk()
        ->assertSee("<title>Identitas Peserta Didik - {$ahmad->name} - {$c7a->name}</title>", false);

    $this->actingAs($proktor)
        ->get(route('report-cards.print.attachment', $ahmad))
        ->assertOk()
        ->assertSee("<title>Lampiran Rapor - {$ahmad->name} - {$c7a->name}</title>", false);

    $this->actingAs($proktor)
        ->get(route('report-cards.print.recap', $ahmad))
        ->assertOk()
        ->assertSee("<title>Rekap Hasil Belajar - {$ahmad->name} - {$c7a->name}</title>", false);

    $this->actingAs($proktor)
        ->get(route('report-cards.print.batch', $c7a))
        ->assertOk()
        ->assertSee("<title>Rapor - {$c7a->name} - {$expectedPeriod}</title>", false);

    $this->actingAs($proktor)
        ->get(route('report-cards.print.scores', $c7a))
        ->assertOk()
        ->assertSee("<title>Nilai Rapor - {$c7a->name} - {$expectedPeriod}</title>", false);

    $this->actingAs($proktor)
        ->get(route('report-cards.print.ledger', $c7a))
        ->assertOk()
        ->assertSee("<title>LEGER NILAI RAPOR - {$c7a->name} - {$expectedPeriod}</title>", false);
});

it('membersihkan karakter tidak aman pada nama siswa agar nama file PDF valid lintas OS', function () {
    $student = new Student(['name' => 'Ahmad / Fulan: "Tes"*?']);
    $classroom = new Classroom(['name' => 'VII A']);
    $period = new AcademicPeriod(['academic_year' => '2025/2026', 'semester' => 'ganjil']);

    $title = PdfDocumentTitle::resolve(
        documentType: 'Rapor',
        packets: collect([['student' => $student]]),
        classroom: $classroom,
        period: $period,
    );

    expect($title)->toBe('Rapor - Ahmad Fulan Tes - VII A - 2025-2026 Ganjil');
});
