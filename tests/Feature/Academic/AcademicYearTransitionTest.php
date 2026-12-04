<?php

use App\Models\User;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\Subject;
use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Models\FinalGrade;
use App\Modules\Homeroom\Models\StudentAttendance;
use App\Modules\Homeroom\Models\StudentHomeroomNote;
use App\Modules\Students\Models\Student;
use App\Modules\Students\Models\StudentEnrollment;
use App\Modules\Students\Models\StudentMutation;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('menampilkan halaman pengaturan dengan dropdown tahun pelajaran dari master data serta tab master tahun pelajaran terpisah', function () {
    $this->seed();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();

    $this->actingAs($proktor)
        ->get(route('academic.index'))
        ->assertOk()
        ->assertSee('Pengaturan Periode Aktif')
        ->assertSee('Tahun Pelajaran Aktif')
        ->assertSee('Semester Aktif')
        ->assertSee('Simpan Pengaturan')
        ->assertDontSee('Daftar Rombel & Wali Kelas')
        ->assertDontSee('Daftar Mata Pelajaran & Guru Pengampu')
        ->assertDontSee('Buka Tahun Ajaran Baru');

    $this->actingAs($proktor)
        ->get(route('academic.index', ['tab' => 'tahun-pelajaran']))
        ->assertOk()
        ->assertSee('Buka Tahun Ajaran Baru')
        ->assertSee('Master Tahun Pelajaran')
        ->assertSee('Semester Genap')
        ->assertDontSee('Atur Periode Manual')
        ->assertDontSee('Bobot NH')
        ->assertDontSee('Sikap Min');
});

it('mengaktifkan bolak-balik ganjil dan genap serta menyinkronkan santri baru yang masuk sebelum kembali ke genap', function () {
    $this->seed();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $ganjil = AcademicPeriod::active();
    expect($ganjil)->not->toBeNull();

    // Pindah Ganjil -> Genap dari dropdown Pengaturan
    $this->actingAs($proktor)
        ->post(route('academic.periods.activate-selection'), [
            'academic_year' => $ganjil->academic_year,
            'semester' => 'genap',
        ])
        ->assertRedirect(route('academic.index'));

    $genap = AcademicPeriod::active();
    expect($genap)->not->toBeNull()
        ->and($genap?->is_active)->toBeTrue()
        ->and(AcademicPeriod::query()->where('is_active', true)->count())->toBe(1)
        ->and($genap?->academic_year)->toBe($ganjil->academic_year)
        ->and($genap?->semester)->toBe('genap')
        ->and(Classroom::query()->where('academic_period_id', $genap->id)->count())->toBeGreaterThan(0);

    // Salah klik: kembali ke Ganjil diperbolehkan dalam TA yang sama
    $this->actingAs($proktor)
        ->post(route('academic.periods.activate-selection'), [
            'academic_year' => $ganjil->academic_year,
            'semester' => 'ganjil',
        ])
        ->assertRedirect(route('academic.index'));

    expect(AcademicPeriod::active()?->id)->toBe($ganjil->id);

    // Ada santri baru masuk saat masih Ganjil
    $c7aGanjil = Classroom::query()->where('academic_period_id', $ganjil->id)->where('name', 'VII A')->firstOrFail();
    $newStudent = Student::query()->create(['nis' => '25999', 'name' => 'Santri Susulan Ganjil', 'gender' => 'L', 'status' => 'active']);
    StudentEnrollment::query()->create([
        'academic_period_id' => $ganjil->id,
        'classroom_id' => $c7aGanjil->id,
        'student_id' => $newStudent->id,
        'is_active' => true,
    ]);

    // Pindah lagi ke Genap -> santri susulan otomatis ikut tersinkron ke kelas Genap
    $this->actingAs($proktor)
        ->post(route('academic.periods.activate-selection'), [
            'academic_year' => $ganjil->academic_year,
            'semester' => 'genap',
        ])
        ->assertRedirect(route('academic.index'));

    expect(StudentEnrollment::query()
        ->where('academic_period_id', $genap->id)
        ->where('student_id', $newStudent->id)
        ->where('is_active', true)
        ->exists())->toBeTrue();
});

it('membawa rombel, walas, santri, dan pengampu otomatis saat pindah semester ganjil ke genap tanpa membawa nilai dan absensi', function () {
    $this->seed();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $ganjil = AcademicPeriod::active();
    expect($ganjil)->not->toBeNull();

    $c7a = Classroom::query()->where('academic_period_id', $ganjil->id)->where('name', 'VII A')->firstOrFail();
    $assignment = TeachingAssignment::query()->where('classroom_id', $c7a->id)->firstOrFail();
    $assignment->update(['status' => 'submitted', 'submitted_at' => now()]);

    $enrollment = StudentEnrollment::query()->where('classroom_id', $c7a->id)->where('is_active', true)->firstOrFail();
    FinalGrade::query()->updateOrCreate(
        ['teaching_assignment_id' => $assignment->id, 'student_id' => $enrollment->student_id],
        ['rph' => 88, 'pts' => 85, 'pas' => 90, 'hpa' => 89, 'predicate' => 'A', 'is_passed' => true],
    );
    StudentAttendance::query()->updateOrCreate(
        ['academic_period_id' => $ganjil->id, 'student_id' => $enrollment->student_id],
        ['classroom_id' => $c7a->id, 'sick' => 2, 'permission' => 1, 'absent' => 0],
    );
    StudentHomeroomNote::query()->updateOrCreate(
        ['academic_period_id' => $ganjil->id, 'student_id' => $enrollment->student_id],
        ['classroom_id' => $c7a->id, 'note' => 'Rajin sekali di semester ganjil.', 'promotion_status' => 'auto'],
    );

    $ganjilGradeCount = FinalGrade::query()->where('teaching_assignment_id', $assignment->id)->count();
    $ganjilAttendanceCount = StudentAttendance::query()->where('academic_period_id', $ganjil->id)->count();

    $this->actingAs($proktor)
        ->post(route('academic.periods.switch-semester'), [
            'semester' => 'genap',
        ])
        ->assertRedirect(route('academic.index'));

    $genap = AcademicPeriod::active();
    expect($genap)->not->toBeNull()
        ->and($genap?->academic_year)->toBe($ganjil->academic_year)
        ->and($genap?->semester)->toBe('genap');

    $c7aGenap = Classroom::query()
        ->where('academic_period_id', $genap->id)
        ->where('name', 'VII A')
        ->first();
    expect($c7aGenap)->not->toBeNull()
        ->and($c7aGenap?->homeroom_teacher_id)->toBe($c7a->homeroom_teacher_id);

    $assignmentGenap = TeachingAssignment::query()
        ->where('academic_period_id', $genap->id)
        ->where('classroom_id', $c7aGenap->id)
        ->where('subject_id', $assignment->subject_id)
        ->first();
    expect($assignmentGenap)->not->toBeNull()
        ->and($assignmentGenap?->teacher_id)->toBe($assignment->teacher_id)
        ->and($assignmentGenap?->status)->toBe('draft')
        ->and($assignmentGenap?->submitted_at)->toBeNull();

    expect(FinalGrade::query()->where('teaching_assignment_id', $assignmentGenap->id)->count())->toBe(0)
        ->and(StudentAttendance::query()->where('academic_period_id', $genap->id)->count())->toBe(0)
        ->and(StudentHomeroomNote::query()->where('academic_period_id', $genap->id)->count())->toBe(0)
        ->and(FinalGrade::query()->where('teaching_assignment_id', $assignment->id)->count())->toBe($ganjilGradeCount)
        ->and(StudentAttendance::query()->where('academic_period_id', $ganjil->id)->count())->toBe($ganjilAttendanceCount);
});

it('melarang mundur atau loncat tahun pelajaran di master TA serta mengizinkan hapus TA berstatus terdaftar', function () {
    $this->seed();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();

    // Ditolak mundur ke 2024/2025
    $this->actingAs($proktor)
        ->post(route('academic.periods.master.store'), [
            'academic_year' => '2024/2025',
            'semester' => 'ganjil',
        ])
        ->assertSessionHasErrors('academic_year');

    // Ditolak loncat jauh ke 2029/2030
    $this->actingAs($proktor)
        ->post(route('academic.periods.master.store'), [
            'academic_year' => '2029/2030',
            'semester' => 'ganjil',
        ])
        ->assertSessionHasErrors('academic_year');

    // Berhasil menambah +1 tahun berurutan (2026/2027) lalu dapat dihapus jika belum dibuka
    $this->actingAs($proktor)
        ->post(route('academic.periods.master.store'), [
            'academic_year' => '2026/2027',
            'semester' => 'ganjil',
        ])
        ->assertRedirect(route('academic.index', ['tab' => 'tahun-pelajaran']));

    $draftPeriod = AcademicPeriod::query()->where('academic_year', '2026/2027')->firstOrFail();

    $this->actingAs($proktor)
        ->delete(route('academic.periods.master.destroy', $draftPeriod))
        ->assertRedirect(route('academic.index', ['tab' => 'tahun-pelajaran']));

    expect(AcademicPeriod::query()->find($draftPeriod->id))->toBeNull();
});

it('mengunci buka TA baru saat masih semester ganjil, mewajibkan konfirmasi ketik tahun, melarang mundur TA, dan menyediakan arsip rapor read-only', function () {
    $this->seed();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $ganjil = AcademicPeriod::active();
    expect($ganjil)->not->toBeNull();

    $this->actingAs($proktor)
        ->post(route('academic.periods.master.store'), [
            'academic_year' => '2026/2027',
            'semester' => 'ganjil',
        ])
        ->assertRedirect(route('academic.index', ['tab' => 'tahun-pelajaran']));

    // 1. Ditolak buka TA baru saat masih Semester Ganjil
    $this->actingAs($proktor)
        ->post(route('academic.periods.transition'), [
            'academic_year' => '2026/2027',
            'confirm_academic_year' => '2026/2027',
            'semester' => 'ganjil',
        ])
        ->assertSessionHasErrors('academic_year');

    // Pindah ke Semester Genap 2025/2026
    $this->actingAs($proktor)
        ->post(route('academic.periods.switch-semester'), ['semester' => 'genap'])
        ->assertRedirect(route('academic.index'));

    $genap = AcademicPeriod::active();
    expect($genap?->semester)->toBe('genap');

    $old7a = Classroom::query()->where('academic_period_id', $genap->id)->where('name', 'VII A')->firstOrFail();
    $old8a = Classroom::query()->where('academic_period_id', $genap->id)->where('name', 'VIII A')->firstOrFail();
    $old9a = Classroom::query()->where('academic_period_id', $genap->id)->where('name', 'IX A')->firstOrFail();

    $walasIbuA = $old7a->homeroomTeacher;
    $walasIbuF = User::factory()->create(['name' => 'Ibu F Contoh', 'is_active' => true]);

    $s7 = Student::query()->create(['nis' => '25701', 'name' => 'Ahmad Tujuh', 'gender' => 'L', 'status' => 'active']);
    $s7Retained = Student::query()->create(['nis' => '25702', 'name' => 'Budi Tinggal', 'gender' => 'L', 'status' => 'active']);
    $s8 = Student::query()->create(['nis' => '25801', 'name' => 'Citra Delapan', 'gender' => 'P', 'status' => 'active']);
    $s9 = Student::query()->create(['nis' => '25901', 'name' => 'Dina Sembilan', 'gender' => 'P', 'status' => 'active']);

    StudentEnrollment::query()->create(['academic_period_id' => $genap->id, 'classroom_id' => $old7a->id, 'student_id' => $s7->id, 'is_active' => true]);
    StudentEnrollment::query()->create(['academic_period_id' => $genap->id, 'classroom_id' => $old7a->id, 'student_id' => $s7Retained->id, 'is_active' => true]);
    StudentEnrollment::query()->create(['academic_period_id' => $genap->id, 'classroom_id' => $old8a->id, 'student_id' => $s8->id, 'is_active' => true]);
    StudentEnrollment::query()->create(['academic_period_id' => $genap->id, 'classroom_id' => $old9a->id, 'student_id' => $s9->id, 'is_active' => true]);

    $fiqih = Subject::query()->where('code', 'FQH')->firstOrFail();
    $oldAssignment = TeachingAssignment::query()->firstOrCreate(
        ['classroom_id' => $old7a->id, 'subject_id' => $fiqih->id],
        ['academic_period_id' => $genap->id, 'teacher_id' => $walasIbuA?->id, 'weekly_hours' => 2, 'weight_nh' => 70, 'weight_pts' => 0, 'weight_pas' => 30, 'status' => 'submitted'],
    );
    FinalGrade::query()->create([
        'teaching_assignment_id' => $oldAssignment->id,
        'student_id' => $s7->id,
        'rph' => 90,
        'pts' => 0,
        'pas' => 90,
        'hpa' => 90,
        'predicate' => 'A',
        'is_passed' => true,
    ]);

    // 2. Ditolak jika konfirmasi ketik tahun salah
    $this->actingAs($proktor)
        ->post(route('academic.periods.transition'), [
            'academic_year' => '2026/2027',
            'confirm_academic_year' => '2025/2026',
            'semester' => 'ganjil',
        ])
        ->assertSessionHasErrors('confirm_academic_year');

    $studentCountBefore = Student::query()->count();

    // 3. Berhasil buka TA 2026/2027 dari Semester Genap dengan konfirmasi yang benar
    $this->actingAs($proktor)
        ->post(route('academic.periods.transition'), [
            'academic_year' => '2026/2027',
            'confirm_academic_year' => '2026/2027',
            'semester' => 'ganjil',
            'homerooms' => [
                $old7a->id => null,
                $old8a->id => $walasIbuF->id,
                $old9a->id => $walasIbuA?->id,
            ],
            'retained_student_ids' => [$s7Retained->id],
            'copy_assignments' => '1',
        ])
        ->assertRedirect(route('academic.index'));

    $newPeriod = AcademicPeriod::active();
    expect($newPeriod?->academic_year)->toBe('2026/2027')
        ->and(Student::query()->count())->toBe($studentCountBefore);

    $new7a = Classroom::query()->where('academic_period_id', $newPeriod->id)->where('name', 'VII A')->firstOrFail();
    $new8a = Classroom::query()->where('academic_period_id', $newPeriod->id)->where('name', 'VIII A')->firstOrFail();
    $new9a = Classroom::query()->where('academic_period_id', $newPeriod->id)->where('name', 'IX A')->firstOrFail();

    expect($new8a->homeroom_teacher_id)->toBe($walasIbuF->id)
        ->and($old7a->fresh()->homeroom_teacher_id)->toBe($walasIbuA?->id)
        ->and(StudentEnrollment::query()->where('academic_period_id', $newPeriod->id)->where('student_id', $s7->id)->value('classroom_id'))->toBe($new8a->id)
        ->and(StudentEnrollment::query()->where('academic_period_id', $newPeriod->id)->where('student_id', $s7Retained->id)->value('classroom_id'))->toBe($new7a->id)
        ->and(StudentEnrollment::query()->where('academic_period_id', $newPeriod->id)->where('student_id', $s8->id)->value('classroom_id'))->toBe($new9a->id)
        ->and($s9->fresh()->status)->toBe('graduated')
        ->and(StudentMutation::query()->where('student_id', $s9->id)->where('category', 'graduated')->exists())->toBeTrue();

    // 4. Dilarang memundurkan Tahun Pelajaran kembali ke 2025/2026 (lewat Pengaturan, Aktifkan, maupun Periode Manual)
    $this->actingAs($proktor)
        ->post(route('academic.periods.activate-selection'), [
            'academic_year' => '2025/2026',
            'semester' => 'genap',
        ])
        ->assertSessionHasErrors();

    $this->actingAs($proktor)
        ->post(route('academic.periods.activate', $genap))
        ->assertSessionHasErrors();

    $this->actingAs($proktor)
        ->post(route('academic.periods.store'), [
            'academic_year' => '2025/2026',
            'semester' => 'ganjil',
            'default_weight_nh' => 70,
            'default_weight_pts' => 0,
            'default_weight_pas' => 30,
            'min_attendance_percent' => 80,
            'max_unfinished_subjects' => 2,
            'min_attitude_score' => 70,
        ])
        ->assertSessionHasErrors();

    expect(AcademicPeriod::active()?->id)->toBe($newPeriod->id);

    // 5. Arsip rapor TA lama tetap dapat dibuka & dicetak (read-only) di halaman khusus Arsip Rapor tanpa mengubah TA aktif
    $this->actingAs($proktor)
        ->get(route('report-cards.archive', ['periode' => $genap->id, 'tingkat' => 'IX', 'kelas' => $old9a->id]))
        ->assertOk()
        ->assertSee('Mode')
        ->assertSee('Arsip Rapor')
        ->assertSee('Dina Sembilan');

    $this->actingAs($proktor)
        ->get(route('report-cards.index', ['periode' => $genap->id, 'tingkat' => 'IX', 'kelas' => $old9a->id]))
        ->assertOk()
        ->assertSee('Arsip Rapor')
        ->assertSee('Dina Sembilan');

    $this->actingAs($proktor)
        ->get(route('report-cards.print.student', ['student' => $s9, 'periode' => $genap->id]))
        ->assertOk()
        ->assertSee('DINA SEMBILAN');

    expect(AcademicPeriod::active()?->academic_year)->toBe('2026/2027');
});
