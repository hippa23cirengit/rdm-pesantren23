<?php

use App\Models\User;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\Subject;
use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Models\FinalGrade;
use App\Modules\ReportCards\Queries\ReportCardsQuery;
use App\Modules\Students\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('menampilkan kolom Capaian Kompetensi di halaman Penilaian guru dengan rumus RDM tanpa kalimat negatif saat semua TP tuntas', function () {
    $this->seed();

    $guru = User::query()->where('email', 'guru@contoh.test')->firstOrFail();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $c7a = Classroom::query()->where('name', 'VII A')->firstOrFail();
    $fqh = Subject::query()->where('code', 'FQH')->firstOrFail();
    $assignment = TeachingAssignment::query()
        ->where('classroom_id', $c7a->id)
        ->where('subject_id', $fqh->id)
        ->firstOrFail();

    $s1 = Student::query()->where('nis', '2025001')->firstOrFail();
    $s2 = Student::query()->where('nis', '2025002')->firstOrFail();
    $s3 = Student::query()->where('nis', '2025003')->firstOrFail();

    $assignment->sumatifAssessments()->delete();
    $assignment->termExamScores()->delete();
    FinalGrade::query()->where('teaching_assignment_id', $assignment->id)->delete();

    // Semua TP S1 & S2 tuntas >= 75 (S1 tertinggi TP3=85 Baik, S2 tertinggi TP3=98 Sangat Baik, S3 tertinggi TP1=78 Cukup & TP3=68 Belum Tercapai)
    $this->actingAs($guru)->post(route('grading.sumatif.assessments.store', $assignment), [
        'tp_number' => 1,
        'material_summary' => 'memahami konsep dasar ibadah',
        'threshold_score' => 75,
        'scores' => [$s1->id => 75, $s2->id => 80, $s3->id => 78],
    ])->assertRedirect();

    $this->actingAs($guru)->post(route('grading.sumatif.assessments.store', $assignment), [
        'tp_number' => 2,
        'material_summary' => 'menganalisis tata cara bersuci',
        'threshold_score' => 75,
        'scores' => [$s1->id => 80, $s2->id => 85, $s3->id => 76],
    ])->assertRedirect();

    $this->actingAs($guru)->post(route('grading.sumatif.assessments.store', $assignment), [
        'tp_number' => 3,
        'material_summary' => 'mempraktikkan tata cara shalat berjamaah',
        'threshold_score' => 75,
        'scores' => [$s1->id => 85, $s2->id => 98, $s3->id => 68],
    ])->assertRedirect();

    $finalS1 = FinalGrade::query()->where('teaching_assignment_id', $assignment->id)->where('student_id', $s1->id)->firstOrFail();
    $finalS2 = FinalGrade::query()->where('teaching_assignment_id', $assignment->id)->where('student_id', $s2->id)->firstOrFail();
    $finalS3 = FinalGrade::query()->where('teaching_assignment_id', $assignment->id)->where('student_id', $s3->id)->firstOrFail();

    expect($finalS1->competency_description)
        ->toBe('Menunjukkan penguasaan yang baik dalam mempraktikkan tata cara shalat berjamaah.')
        ->and($finalS1->competency_description)->not->toContain('Perlu')
        ->and($finalS1->is_competency_customized)->toBeFalse();

    expect($finalS2->competency_description)
        ->toBe('Menunjukkan penguasaan yang sangat baik dalam mempraktikkan tata cara shalat berjamaah.')
        ->and($finalS2->competency_description)->not->toContain('Perlu');

    expect($finalS3->competency_description)
        ->toBe('Menunjukkan penguasaan yang cukup dalam memahami konsep dasar ibadah. Perlu bimbingan dan pendampingan lebih lanjut dalam mempraktikkan tata cara shalat berjamaah.');

    // Tampil langsung pada halaman Penilaian akun guru
    $this->actingAs($guru)
        ->get(route('grading.index', ['mapel' => 'FQH', 'kelas' => 'VII A']))
        ->assertOk()
        ->assertSee('Capaian Kompetensi')
        ->assertSee($finalS1->competency_description)
        ->assertSee($finalS2->competency_description)
        ->assertSee($finalS3->competency_description);

    // Sinkron 1:1 pada paket rapor dan cetak rapor santri
    $packetS1 = app(ReportCardsQuery::class)->forStudent($s1->id)['previewPacket'];
    $fqhRow = $packetS1['scores']->firstWhere('code', 'FQH');
    expect($fqhRow['competency'])->toBe($finalS1->competency_description);

    $this->actingAs($proktor)
        ->get(route('report-cards.print.student', $s1))
        ->assertOk()
        ->assertSee($finalS1->competency_description);
});

it('mengizinkan guru mengustom dan mereset Capaian Kompetensi per santri dan menyinkronkan 1:1 ke rapor', function () {
    $this->seed();

    $guru = User::query()->where('email', 'guru@contoh.test')->firstOrFail();
    $otherGuru = User::query()->where('email', 'fatimah@contoh.test')->firstOrFail();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $c7a = Classroom::query()->where('name', 'VII A')->firstOrFail();
    $fqh = Subject::query()->where('code', 'FQH')->firstOrFail();
    $assignment = TeachingAssignment::query()
        ->where('classroom_id', $c7a->id)
        ->where('subject_id', $fqh->id)
        ->firstOrFail();

    $s1 = Student::query()->where('nis', '2025001')->firstOrFail();
    $s2 = Student::query()->where('nis', '2025002')->firstOrFail();

    $assignment->sumatifAssessments()->delete();
    $this->actingAs($guru)->post(route('grading.sumatif.assessments.store', $assignment), [
        'tp_number' => 1,
        'material_summary' => 'strategi dakwah nabi periode awal',
        'threshold_score' => 75,
        'scores' => [$s1->id => 85, $s2->id => 95],
    ])->assertRedirect();

    $autoS2 = FinalGrade::query()->where('teaching_assignment_id', $assignment->id)->where('student_id', $s2->id)->firstOrFail()->competency_description;

    // Guru lain ditolak
    $this->actingAs($otherGuru)
        ->put(route('grading.competency.save', $assignment), [
            'descriptions' => [$s1->id => 'Tidak berhak'],
        ])
        ->assertForbidden();

    // Guru pengampu kustom kalimat S1; S2 tetap memakai teks otomatis identik
    $customText = 'Menunjukkan pemahaman istimewa dalam menganalisis keteladanan dakwah periode awal serta aktif berdiskusi.';
    $this->actingAs($guru)
        ->put(route('grading.competency.save', $assignment), [
            'action' => 'save',
            'descriptions' => [
                $s1->id => $customText,
                $s2->id => $autoS2,
            ],
        ])
        ->assertRedirect(route('grading.index', ['mapel' => 'FQH', 'kelas' => 'VII A']))
        ->assertSessionHas('status');

    $gradeS1 = FinalGrade::query()->where('teaching_assignment_id', $assignment->id)->where('student_id', $s1->id)->firstOrFail();
    $gradeS2 = FinalGrade::query()->where('teaching_assignment_id', $assignment->id)->where('student_id', $s2->id)->firstOrFail();
    expect($gradeS1->competency_description)->toBe($customText)
        ->and($gradeS1->is_competency_customized)->toBeTrue()
        ->and($gradeS2->is_competency_customized)->toBeFalse();

    // Hitung ulang nilai PAS: teks kustom S1 tetap terjaga!
    $this->actingAs($guru)
        ->put(route('grading.sas.save', $assignment), [
            'action' => 'save',
            'pas' => [$s1->id => 92, $s2->id => 94],
        ])
        ->assertRedirect();

    expect($gradeS1->fresh()->competency_description)->toBe($customText)
        ->and($gradeS1->fresh()->is_competency_customized)->toBeTrue();

    // PDF Rapor mencetak teks kustom persis dari akun guru
    $this->actingAs($proktor)
        ->get(route('report-cards.print.student', $s1))
        ->assertOk()
        ->assertSee($customText);

    // Ditolak bila nilai sudah dikunci (submitted)
    $assignment->update(['status' => 'submitted']);
    $this->actingAs($guru)
        ->put(route('grading.competency.save', $assignment), [
            'action' => 'save',
            'descriptions' => [$s1->id => 'Saat terkunci'],
        ])
        ->assertSessionHasErrors('status');

    // Buka kunci lalu reset ke otomatis
    $assignment->update(['status' => 'draft']);
    $this->actingAs($guru)
        ->put(route('grading.competency.save', $assignment), [
            'action' => 'reset_all',
        ])
        ->assertRedirect();

    $resetS1 = $gradeS1->fresh();
    expect($resetS1->is_competency_customized)->toBeFalse()
        ->and($resetS1->competency_description)->toBe('Menunjukkan penguasaan yang baik dalam strategi dakwah nabi periode awal.');
});
