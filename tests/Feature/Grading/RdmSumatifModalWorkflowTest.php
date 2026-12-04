<?php

use App\Models\User;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\Subject;
use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Models\FinalGrade;
use App\Modules\Grading\Models\SumatifAssessment;
use App\Modules\Grading\Models\SumatifScore;
use App\Modules\ReportCards\Queries\ReportCardsQuery;
use App\Modules\Students\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('menampilkan modal Tambah Nilai bergaya RDM pada halaman sumatif', function () {
    $this->seed();

    $guru = User::query()->where('email', 'guru@contoh.test')->firstOrFail();

    $this->actingAs($guru)
        ->get(route('grading.sumatif', ['mapel' => 'FQH', 'kelas' => 'VII A']))
        ->assertOk()
        ->assertSee('Tambah Nilai')
        ->assertSee('TP/LM Ke')
        ->assertSee('Ringkasan TP/Lingkup Materi')
        ->assertSee('Nilai Batas Ketercapaian')
        ->assertSee('Belum Tercapai')
        ->assertSee('Sangat Baik')
        ->assertSee('Ketercapaian')
        ->assertSee('Simpan Nilai')
        ->assertSee('Excel')
        ->assertSee('inputmode="numeric"', false)
        ->assertDontSee('Kelola TP / Kolom');
});

it('menambahkan dan mengubah TP/LM bergaya RDM beserta ringkasan materi, batas ketercapaian, dan nilai per santri', function () {
    $this->seed();

    $guru = User::query()->where('email', 'guru@contoh.test')->firstOrFail();
    $otherGuru = User::query()->where('email', 'fatimah@contoh.test')->firstOrFail();
    $c7a = Classroom::query()->where('name', 'VII A')->firstOrFail();
    $fqh = Subject::query()->where('code', 'FQH')->firstOrFail();
    $assignment = TeachingAssignment::query()
        ->where('classroom_id', $c7a->id)
        ->where('subject_id', $fqh->id)
        ->firstOrFail();

    $s1 = Student::query()->where('nis', '2025001')->firstOrFail();
    $s2 = Student::query()->where('nis', '2025002')->firstOrFail();
    $s3 = Student::query()->where('nis', '2025003')->firstOrFail();

    // Tambah TP/LM baru lengkap dengan nilai seluruh santri sekaligus
    $this->actingAs($guru)
        ->post(route('grading.sumatif.assessments.store', $assignment), [
            'tp_number' => 4,
            'material_summary' => 'Kondisi bangsa Arab sebelum adanya Islam',
            'threshold_score' => 75,
            'scores' => [
                $s1->id => 88,
                $s2->id => 96,
                $s3->id => 72,
            ],
        ])
        ->assertRedirect(route('grading.sumatif', ['mapel' => 'FQH', 'kelas' => 'VII A']));

    $assessment = SumatifAssessment::query()
        ->where('teaching_assignment_id', $assignment->id)
        ->where('title', 'TP 4')
        ->firstOrFail();

    expect($assessment->sort_order)->toBe(4)
        ->and($assessment->material_summary)->toBe('Kondisi bangsa Arab sebelum adanya Islam')
        ->and($assessment->threshold_score)->toBe(75)
        ->and(SumatifScore::query()->where('sumatif_assessment_id', $assessment->id)->where('student_id', $s1->id)->value('score'))->toBe(88)
        ->and(SumatifScore::query()->where('sumatif_assessment_id', $assessment->id)->where('student_id', $s2->id)->value('score'))->toBe(96)
        ->and(SumatifScore::query()->where('sumatif_assessment_id', $assessment->id)->where('student_id', $s3->id)->value('score'))->toBe(72);

    // Guru lain ditolak mengubah TP/LM
    $this->actingAs($otherGuru)
        ->put(route('grading.sumatif.assessments.update', [$assignment, $assessment]), [
            'tp_number' => 4,
            'material_summary' => 'Diubah guru lain',
            'threshold_score' => 75,
            'scores' => [$s1->id => 50],
        ])
        ->assertForbidden();

    // Ubah TP/LM yang sama (ringkasan, batas ketercapaian, dan nilai santri)
    $this->actingAs($guru)
        ->put(route('grading.sumatif.assessments.update', [$assignment, $assessment]), [
            'tp_number' => 5,
            'material_summary' => 'Memahami thaharah dan tata cara wudhu dengan benar',
            'threshold_score' => 78,
            'scores' => [
                $s1->id => 94,
                $s2->id => 92,
                $s3->id => 78,
            ],
        ])
        ->assertRedirect(route('grading.sumatif', ['mapel' => 'FQH', 'kelas' => 'VII A']));

    $assessment->refresh();
    expect($assessment->title)->toBe('TP 5')
        ->and($assessment->sort_order)->toBe(5)
        ->and($assessment->material_summary)->toBe('Memahami thaharah dan tata cara wudhu dengan benar')
        ->and($assessment->threshold_score)->toBe(78)
        ->and(SumatifScore::query()->where('sumatif_assessment_id', $assessment->id)->where('student_id', $s1->id)->value('score'))->toBe(94);

    // Nilai akhir ikut terhitung ulang
    $finalS1 = FinalGrade::query()
        ->where('teaching_assignment_id', $assignment->id)
        ->where('student_id', $s1->id)
        ->firstOrFail();
    expect($finalS1->rph)->toBe(88);

    // Saat nilai sudah dikunci (submitted), update TP/LM ditolak
    $assignment->update(['status' => 'submitted']);
    $this->actingAs($guru)
        ->put(route('grading.sumatif.assessments.update', [$assignment, $assessment]), [
            'tp_number' => 5,
            'material_summary' => 'Terkunci',
            'threshold_score' => 78,
            'scores' => [$s1->id => 90],
        ])
        ->assertSessionHasErrors('status');
});

it('menyusun teks Capaian Kompetensi rapor otomatis dari ringkasan TP/Lingkup Materi', function () {
    $this->seed();

    $guru = User::query()->where('email', 'guru@contoh.test')->firstOrFail();
    $c7a = Classroom::query()->where('name', 'VII A')->firstOrFail();
    $fqh = Subject::query()->where('code', 'FQH')->firstOrFail();
    $assignment = TeachingAssignment::query()
        ->where('classroom_id', $c7a->id)
        ->where('subject_id', $fqh->id)
        ->firstOrFail();
    $s1 = Student::query()->where('nis', '2025001')->firstOrFail();

    // Bersihkan sumatif bawaan untuk FQH VII A lalu buat 2 TP dengan ringkasan materi jelas
    $assignment->sumatifAssessments()->delete();

    $this->actingAs($guru)->post(route('grading.sumatif.assessments.store', $assignment), [
        'tp_number' => 1,
        'material_summary' => 'memahami kondisi bangsa Arab sebelum Islam',
        'threshold_score' => 75,
        'scores' => [$s1->id => 95],
    ])->assertRedirect();

    $this->actingAs($guru)->post(route('grading.sumatif.assessments.store', $assignment), [
        'tp_number' => 2,
        'material_summary' => 'menganalisis dakwah Rasulullah di Makkah',
        'threshold_score' => 75,
        'scores' => [$s1->id => 70],
    ])->assertRedirect();

    $reportData = app(ReportCardsQuery::class)->get(classroomId: $c7a->id);
    $packetS1 = $reportData['packets']->first(static fn (array $packet): bool => $packet['student']->id === $s1->id);
    $fqhRow = $packetS1['scores']->firstWhere('code', 'FQH');

    expect($fqhRow['competency'])
        ->toContain('memahami kondisi bangsa Arab sebelum Islam')
        ->toContain('menganalisis dakwah Rasulullah di Makkah');
});
