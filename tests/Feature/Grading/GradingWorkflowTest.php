<?php

use App\Models\User;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\Subject;
use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Models\FinalGrade;
use App\Modules\Grading\Models\SumatifAssessment;
use App\Modules\Students\Models\Student;
use App\Modules\Students\Models\StudentEnrollment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

it('mengelola bobot, sumatif, PAS, kirim nilai, kunci, dan buka kunci oleh proktor', function () {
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

    // Guru lain tidak boleh mengubah penugasan milik guru Salman
    $this->actingAs($otherGuru)
        ->put(route('grading.weights.update', $assignment), [
            'weekly_hours' => 4,
            'weight_nh' => 50,
            'weight_pts' => 25,
            'weight_pas' => 25,
        ])
        ->assertForbidden();

    // Update bobot jadi NH 50%, PTS 0%, PAS 50%
    $this->actingAs($guru)
        ->put(route('grading.weights.update', $assignment), [
            'weekly_hours' => 3,
            'weight_nh' => 50,
            'weight_pts' => 0,
            'weight_pas' => 50,
        ])
        ->assertRedirect(route('grading.weights', ['mapel' => 'FQH', 'kelas' => 'VII A']));

    expect($assignment->fresh()->weekly_hours)->toBe(3);

    // Tambah kolom sumatif baru
    $this->actingAs($guru)
        ->post(route('grading.sumatif.assessments.store', $assignment), [
            'title' => 'Sumatif 4 - Ibadah',
            'default_score' => 90,
        ])
        ->assertRedirect(route('grading.sumatif', ['mapel' => 'FQH', 'kelas' => 'VII A']));

    $newAssessment = SumatifAssessment::query()
        ->where('teaching_assignment_id', $assignment->id)
        ->where('title', 'Sumatif 4 - Ibadah')
        ->firstOrFail();

    // Simpan skor baru pada kolom sumatif & PAS
    $s1 = Student::query()->where('nis', '2025001')->firstOrFail();
    $this->actingAs($guru)
        ->put(route('grading.sumatif.save', $assignment), [
            'scores' => [
                $newAssessment->id => [$s1->id => 94],
            ],
        ])
        ->assertRedirect();

    $this->actingAs($guru)
        ->put(route('grading.sas.save', $assignment), [
            'action' => 'save',
            'pas' => [$s1->id => 92],
        ])
        ->assertRedirect();

    $final = FinalGrade::query()
        ->where('teaching_assignment_id', $assignment->id)
        ->where('student_id', $s1->id)
        ->firstOrFail();
    // Sumatif Ahmad Fulan: 84, 86, 88, 94 -> avg = 88. Weight 50/50 with PAS 92 -> HPA = 90
    expect($final->rph)->toBe(88)
        ->and($final->pas)->toBe(92)
        ->and($final->hpa)->toBe(90);

    // Hapus kolom sumatif 4
    $this->actingAs($guru)
        ->delete(route('grading.sumatif.assessments.destroy', [$assignment, $newAssessment]))
        ->assertRedirect();
    expect(SumatifAssessment::query()->find($newAssessment->id))->toBeNull();

    // Kirim & kunci nilai
    $this->actingAs($guru)
        ->post(route('grading.submit', $assignment))
        ->assertRedirect(route('grading.index', ['mapel' => 'FQH', 'kelas' => 'VII A']));

    expect($assignment->fresh()->status)->toBe('submitted');

    // Edit ditolak saat terkunci
    $this->actingAs($guru)
        ->put(route('grading.sas.save', $assignment), [
            'action' => 'save',
            'pas' => [$s1->id => 50],
        ])
        ->assertSessionHasErrors('status');

    // Proktor membuka kunci
    $this->actingAs($proktor)
        ->post(route('grading.unlock', $assignment))
        ->assertRedirect(route('grading.status', ['kelas' => $c7a->id]));

    expect($assignment->fresh()->status)->toBe('draft');

    DB::flushQueryLog();
    DB::enableQueryLog();

    $this->actingAs($proktor)
        ->get(route('grading.status', ['kelas' => $c7a->id]))
        ->assertOk()
        ->assertSee('Monitoring Status Pengisian & Pengiriman Nilai');

    $queries = implode("\n", array_column(DB::getQueryLog(), 'query'));
    DB::disableQueryLog();

    expect($queries)->not->toMatch('/["`]kkm["`]\s+from\s+["`]subjects["`]/i');
});

it('menolak kirim nilai jika komponen berbobot masih kosong dan mewarisi bobot default periode pada pengampu baru', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $guru = User::query()->where('email', 'guru@contoh.test')->firstOrFail();
    $period = AcademicPeriod::active();
    $period->update([
        'default_weight_nh' => 60,
        'default_weight_pts' => 15,
        'default_weight_pas' => 25,
    ]);

    $c7b = Classroom::query()->create([
        'academic_period_id' => $period->id,
        'curriculum_id' => Classroom::query()->where('name', 'VII A')->firstOrFail()->curriculum_id,
        'grade_level' => 'VII',
        'name' => 'VII B',
    ]);
    $fqh = Subject::query()->where('code', 'FQH')->firstOrFail();

    $this->actingAs($proktor)
        ->put(route('academic.assignments.update'), [
            'classroom_id' => $c7b->id,
            'teachers' => [$fqh->id => $guru->id],
        ])
        ->assertRedirect();

    $newAssignment = TeachingAssignment::query()
        ->where('classroom_id', $c7b->id)
        ->where('subject_id', $fqh->id)
        ->firstOrFail();

    expect($newAssignment->weight_nh)->toBe(60)
        ->and($newAssignment->weight_pts)->toBe(15)
        ->and($newAssignment->weight_pas)->toBe(25);

    // Daftarkan 1 santri tanpa mengisi nilai sumatif/PTS/PAS lalu coba kirim nilai
    $s1 = Student::query()->where('nis', '2025001')->firstOrFail();
    StudentEnrollment::query()->updateOrCreate(
        ['academic_period_id' => $period->id, 'student_id' => $s1->id],
        ['classroom_id' => $c7b->id, 'is_active' => true],
    );

    $this->actingAs($guru)
        ->post(route('grading.submit', $newAssignment))
        ->assertSessionHasErrors('status');

    expect($newAssignment->fresh()->status)->toBe('draft');
});
