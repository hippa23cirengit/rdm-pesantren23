<?php

use App\Models\User;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\ReportCards\Queries\ReportCardsQuery;
use App\Modules\Students\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('menampilkan Jumlah, Rata-rata, dan Peringkat pada PDF Cetak Rapor dan Cetak Nilai sesuai batas peringkat', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $period = AcademicPeriod::active();
    $period->update(['top_rank_limit' => 5]);

    $c7a = Classroom::query()->where('name', 'VII A')->firstOrFail();
    $ahmad = Student::query()->where('nis', '2025001')->firstOrFail();
    $packet = app(ReportCardsQuery::class)->forStudent($ahmad->id)['previewPacket'];

    $this->actingAs($proktor)
        ->get(route('report-cards.print.student', $ahmad))
        ->assertOk()
        ->assertSee('Jumlah')
        ->assertSee('Rata-rata')
        ->assertSee(number_format((float) $packet['avg_score'], 1))
        ->assertSee('Peringkat')
        ->assertSee($packet['rank_label']);

    $this->actingAs($proktor)
        ->get(route('report-cards.print.scores', $c7a))
        ->assertOk()
        ->assertSee('Jumlah')
        ->assertSee('Rata-rata')
        ->assertSee(number_format((float) $packet['avg_score'], 1))
        ->assertSee('Peringkat')
        ->assertSee($packet['rank_label']);

    // Jika batas peringkat diperketat (top 1), santri peringkat >= 2 tidak menampilkan angka peringkatnya
    $period->update(['top_rank_limit' => 1]);
    $secondRankStudent = app(ReportCardsQuery::class)
        ->get(classroomId: $c7a->id)['packets']
        ->firstWhere('rank', 2)['student'];

    $this->actingAs($proktor)
        ->get(route('report-cards.print.student', $secondRankStudent))
        ->assertOk()
        ->assertSee('Tidak ditampilkan (di luar 1 besar)');
});
