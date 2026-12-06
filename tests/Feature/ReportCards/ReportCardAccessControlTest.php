<?php

use App\Models\User;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\AccessControl\Models\Role;
use App\Modules\ReportCards\Queries\ReportCardsQuery;
use App\Modules\Students\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('membatasi wali kelas hanya dapat melihat dan mencetak rapor atau leger milik kelas binaannya sendiri', function () {
    $this->seed();

    $walas7a = User::query()->where('email', 'guru@contoh.test')->firstOrFail();
    $walas8a = User::query()->where('email', 'fatimah@contoh.test')->firstOrFail();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();

    $c7a = Classroom::query()->where('name', 'VII A')->firstOrFail();
    $c8a = Classroom::query()->where('name', 'VIII A')->firstOrFail();
    $s7a = Student::query()->where('nis', '2025001')->firstOrFail();
    $s8a = Student::query()->where('nis', '2024014')->firstOrFail();

    // Ustadzah Fatimah (Wali Kelas VIII A) tidak boleh melihat kelas VII A di dropdown /rapor
    $reportData = app(ReportCardsQuery::class)->get(user: $walas8a, classroomId: $c7a->id);
    expect($reportData['classrooms']->pluck('id')->all())->toBe([$c8a->id])
        ->and($reportData['classroom']?->id)->toBe($c8a->id);

    // Wali Kelas VIII A ditolak mencetak seluruh dokumen kelas VII A dan santri VII A
    $this->actingAs($walas8a)->get(route('report-cards.print.batch', $c7a))->assertForbidden();
    $this->actingAs($walas8a)->get(route('report-cards.print.scores', $c7a))->assertForbidden();
    $this->actingAs($walas8a)->get(route('report-cards.print.covers', $c7a))->assertForbidden();
    $this->actingAs($walas8a)->get(route('report-cards.print.biodata', $c7a))->assertForbidden();
    $this->actingAs($walas8a)->get(route('report-cards.print.ledger', $c7a))->assertForbidden();
    $this->actingAs($walas8a)->get(route('report-cards.export.ledger', $c7a))->assertForbidden();
    $this->actingAs($walas8a)->get(route('report-cards.print.student', $s7a))->assertForbidden();
    $this->actingAs($walas8a)->get(route('report-cards.print.recap', $s7a))->assertForbidden();
    $this->actingAs($walas8a)->get(route('report-cards.print.attachment', $s7a))->assertForbidden();

    // Wali Kelas VIII A tetap diizinkan mencetak dokumen kelas dan santri VIII A binaannya
    $this->actingAs($walas8a)->get(route('report-cards.print.batch', $c8a))->assertOk();
    $this->actingAs($walas8a)->get(route('report-cards.print.ledger', $c8a))->assertOk();
    $this->actingAs($walas8a)->get(route('report-cards.print.student', $s8a))->assertOk();

    // Wali Kelas VII A tetap diizinkan mencetak dokumen kelas VII A
    $this->actingAs($walas7a)->get(route('report-cards.print.student', $s7a))->assertOk();

    // Proktor/Admin dan Mudir tetap dapat mengakses seluruh kelas (sesuai permission masing-masing)
    $this->actingAs($proktor)->get(route('report-cards.print.batch', $c7a))->assertOk();
    $this->actingAs($proktor)->get(route('report-cards.print.batch', $c8a))->assertOk();
    $this->actingAs($proktor)->get(route('report-cards.print.student', $s8a))->assertOk();

    $mudir = User::factory()->create();
    $mudir->roles()->attach(Role::query()->where('slug', 'mudir')->firstOrFail());

    $this->actingAs($mudir)->get(route('report-cards.print.ledger', $c7a))->assertOk();
    $this->actingAs($mudir)->get(route('report-cards.export.ledger', $c8a))->assertOk();
    $this->actingAs($mudir)->get(route('report-cards.print.batch', $c7a))->assertForbidden();
});

it('mengizinkan wali kelas mencetak arsip periode terdahulu untuk kelas binaannya saja', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $walas7a = User::query()->where('email', 'guru@contoh.test')->firstOrFail();
    $walas8a = User::query()->where('email', 'fatimah@contoh.test')->firstOrFail();

    $oldPeriod = AcademicPeriod::active();
    $c7aOld = Classroom::query()->where('academic_period_id', $oldPeriod->id)->where('name', 'VII A')->firstOrFail();
    $s7a = Student::query()->where('nis', '2025001')->firstOrFail();

    // Pindah ke semester genap agar periode ganjil menjadi arsip
    $this->actingAs($proktor)->post(route('academic.periods.switch-semester'), [
        'semester' => 'genap',
    ])->assertRedirect();

    $this->actingAs($walas8a)
        ->get(route('report-cards.print.student', ['student' => $s7a, 'periode' => $oldPeriod->id]))
        ->assertForbidden();

    $this->actingAs($walas7a)
        ->get(route('report-cards.print.student', ['student' => $s7a, 'periode' => $oldPeriod->id]))
        ->assertOk();

    $this->actingAs($walas7a)
        ->get(route('report-cards.print.batch', $c7aOld))
        ->assertOk();
});

it('mengizinkan mudir merangkap wali kelas melihat leger seluruh kelas sambil menjaga cetak PDF rapor hanya untuk kelas binaannya', function () {
    $this->seed();

    $walas7aMudir = User::query()->where('email', 'guru@contoh.test')->firstOrFail();
    $walas7aMudir->roles()->syncWithoutDetaching([Role::query()->where('slug', 'mudir')->firstOrFail()->id]);

    $c7a = Classroom::query()->where('name', 'VII A')->firstOrFail();
    $c8a = Classroom::query()->where('name', 'VIII A')->firstOrFail();
    $s7a = Student::query()->where('nis', '2025001')->firstOrFail();
    $s8a = Student::query()->where('nis', '2024014')->firstOrFail();

    // Sebagai Mudir + Walas VII A, daftar rombel di /rapor harus tetap menampilkan seluruh kelas untuk Leger
    $reportData = app(ReportCardsQuery::class)->get(user: $walas7aMudir, classroomId: $c8a->id);
    expect($reportData['classrooms']->pluck('id')->all())->toContain($c7a->id, $c8a->id)
        ->and($reportData['classroom']?->id)->toBe($c8a->id);

    // Leger kelas manapun bisa diakses
    $this->actingAs($walas7aMudir)->get(route('report-cards.print.ledger', $c7a))->assertOk();
    $this->actingAs($walas7aMudir)->get(route('report-cards.print.ledger', $c8a))->assertOk();
    $this->actingAs($walas7aMudir)->get(route('report-cards.export.ledger', $c8a))->assertOk();

    // Cetak PDF rapor hanya boleh untuk kelas binaannya (VII A), kelas lain tetap 403
    $this->actingAs($walas7aMudir)->get(route('report-cards.print.batch', $c7a))->assertOk();
    $this->actingAs($walas7aMudir)->get(route('report-cards.print.student', $s7a))->assertOk();
    $this->actingAs($walas7aMudir)->get(route('report-cards.print.batch', $c8a))->assertForbidden();
    $this->actingAs($walas7aMudir)->get(route('report-cards.print.student', $s8a))->assertForbidden();

    // Pada halaman /rapor kelas VII A tombol PDF muncul, namun pada kelas VIII A disembunyikan (hanya Leger)
    $ownPage = $this->actingAs($walas7aMudir)->get(route('report-cards.index', ['kelas' => $c7a->id]))->assertOk();
    $otherPage = $this->actingAs($walas7aMudir)->get(route('report-cards.index', ['kelas' => $c8a->id]))->assertOk();
    expect($ownPage->getContent())->toContain('Semua Rapor')
        ->and($otherPage->getContent())->not->toContain('Semua Rapor')
        ->and($otherPage->getContent())->toContain('Legger Excel');
});
