<?php

use App\Models\User;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\Subject;
use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Models\FinalGrade;
use App\Modules\Grading\Models\SumatifAssessment;
use App\Modules\Grading\Models\SumatifScore;
use App\Modules\Grading\Models\TermExamScore;
use App\Modules\Homeroom\Models\StudentAchievement;
use App\Modules\Homeroom\Models\StudentAttendance;
use App\Modules\Homeroom\Models\StudentHomeroomNote;
use App\Modules\Homeroom\Models\StudentPersonality;
use App\Modules\Students\Models\Student;
use App\Modules\Students\Models\StudentEnrollment;
use App\Modules\Students\Models\StudentMutation;
use App\Modules\Students\Models\StudentTransfer;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('menambah, melihat detail, mengubah biodata, memindahkan kelas, menaikkan, dan memutasi santri', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $period = AcademicPeriod::active();
    $c7a = Classroom::query()->where('name', 'VII A')->firstOrFail();
    $c7b = Classroom::query()->create([
        'academic_period_id' => $period->id,
        'grade_level' => 'VII',
        'name' => 'VII B',
    ]);
    $c8a = Classroom::query()->where('name', 'VIII A')->firstOrFail();

    // 1. Tambah santri baru lengkap ke VII A
    $this->actingAs($proktor)
        ->post(route('students.store'), [
            'nis' => '2025999',
            'nisn' => '0129999999',
            'name' => 'Santri Contoh Baru',
            'gender' => 'L',
            'classroom_id' => $c7a->id,
            'birth_place' => 'Bandung',
            'birth_date' => '2012-09-10',
            'religion' => 'Islam',
            'family_status' => 'Anak Kandung',
            'birth_order' => 1,
            'phone' => '081200001111',
            'address' => 'Jl. Contoh Domisili No. 1',
            'origin_school' => 'SDN Contoh 01',
            'accepted_date' => '2025-07-14',
            'accepted_grade' => 'VII',
            'father_name' => 'Bapak Contoh',
            'mother_name' => 'Ibu Contoh',
            'father_job' => 'Wiraswasta / Pedagang',
            'mother_job' => 'Ibu Rumah Tangga',
            'parent_address' => 'Jl. Contoh Orang Tua No. 1',
        ])
        ->assertRedirect(route('students.index', ['rombel' => $c7a->id]));

    $student = Student::query()->where('nis', '2025999')->firstOrFail();
    expect($student->family_status)->toBe('Anak Kandung')
        ->and($student->birth_order)->toBe(1)
        ->and($student->phone)->toBe('081200001111')
        ->and($student->accepted_grade)->toBe('VII')
        ->and($student->father_job)->toBe('Wiraswasta / Pedagang');

    // 2. Detail, cetak biodata, & ubah biodata lengkap
    $this->actingAs($proktor)
        ->get(route('students.show', $student))
        ->assertOk()
        ->assertSee('Santri Contoh Baru')
        ->assertSee('Anak Kandung')
        ->assertSee('Wiraswasta / Pedagang');

    $this->actingAs($proktor)
        ->put(route('students.update', $student), [
            'nis' => '2025999',
            'nisn' => '0129999999',
            'name' => 'Santri Contoh Diperbarui',
            'gender' => 'L',
            'classroom_id' => $c7a->id,
            'birth_place' => 'Cimahi',
            'religion' => 'Islam',
            'family_status' => 'Anak Kandung',
            'birth_order' => 2,
            'phone' => '081200002222',
            'father_name' => 'Bapak Contoh',
            'father_job' => 'Buruh (Tani/Pabrik/Bangunan)',
            'mother_job' => 'Tidak Bekerja',
            'guardian_name' => 'Wali Contoh',
            'guardian_job' => 'Karyawan Swasta',
            'guardian_address' => 'Jl. Wali Contoh No. 2',
        ])
        ->assertRedirect(route('students.show', $student));

    expect($student->fresh()->name)->toBe('Santri Contoh Diperbarui')
        ->and($student->fresh()->birth_order)->toBe(2)
        ->and($student->fresh()->guardian_name)->toBe('Wali Contoh')
        ->and($student->fresh()->guardian_job)->toBe('Karyawan Swasta');

    // 3. Pindah kelas VII A -> VII B
    $this->actingAs($proktor)
        ->post(route('students.transfers.store'), [
            'student_id' => $student->id,
            'to_classroom_id' => $c7b->id,
            'transfer_date' => '2025-11-01',
            'reason' => 'Penyesuaian kapasitas rombel',
        ])
        ->assertRedirect(route('students.transfers'));

    expect(StudentEnrollment::query()
        ->where('academic_period_id', $period->id)
        ->where('student_id', $student->id)
        ->value('classroom_id'))->toBe($c7b->id);
    expect(StudentTransfer::query()->where('student_id', $student->id)->count())->toBe(1);

    // 4. Pindah kelas lintas tingkat (VII B -> VIII A) ditolak karena kenaikan hanya lewat Buka Tahun Ajaran Baru
    $this->actingAs($proktor)
        ->post(route('students.transfers.store'), [
            'student_id' => $student->id,
            'to_classroom_id' => $c8a->id,
            'transfer_date' => '2025-11-02',
            'reason' => 'Coba lompat tingkat',
        ])
        ->assertSessionHasErrors('to_classroom_id');

    expect(StudentEnrollment::query()
        ->where('academic_period_id', $period->id)
        ->where('student_id', $student->id)
        ->value('classroom_id'))->toBe($c7b->id);

    // 5. Mutasi keluar
    $this->actingAs($proktor)
        ->post(route('students.alumni.store'), [
            'student_id' => $student->id,
            'category' => 'transferred',
            'mutation_date' => '2025-12-01',
            'destination_school' => 'MTs Contoh Lain',
            'letter_number' => '099/MTs/2025',
            'reason' => 'Ikut orang tua pindah tugas',
        ])
        ->assertRedirect(route('students.alumni'));

    expect($student->fresh()->status)->toBe('transferred');
    expect(StudentMutation::query()->where('student_id', $student->id)->exists())->toBeTrue();
});

it('mengarahkan jalur lama naik kelas ke satu gerbang buka tahun ajaran baru dan menolak pindah kelas lintas periode', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $period = AcademicPeriod::active();
    $otherPeriod = AcademicPeriod::query()->create([
        'academic_year' => '2026/2027',
        'semester' => 'ganjil',
        'is_active' => false,
    ]);
    $otherPeriodClassroom = Classroom::query()->create([
        'academic_period_id' => $otherPeriod->id,
        'grade_level' => 'VII',
        'name' => 'VII A',
    ]);

    $enrollment = StudentEnrollment::query()
        ->where('academic_period_id', $period->id)
        ->where('is_active', true)
        ->firstOrFail();

    $this->actingAs($proktor)
        ->post(route('students.transfers.store'), [
            'student_id' => $enrollment->student_id,
            'to_classroom_id' => $otherPeriodClassroom->id,
            'transfer_date' => '2025-11-05',
            'reason' => 'Coba lintas periode',
        ])
        ->assertSessionHasErrors('to_classroom_id');

    $this->actingAs($proktor)
        ->get('/santri/naik-kelas')
        ->assertRedirect(route('academic.index', ['tab' => 'tahun-pelajaran']));

    $this->actingAs($proktor)
        ->post('/santri/naik-kelas', [])
        ->assertStatus(405);

    $this->actingAs($proktor)
        ->get(route('students.index'))
        ->assertOk()
        ->assertDontSee('/santri/naik-kelas');
});

it('mengunci perubahan rombel di form ubah data santri dan menyinkronkan nilai serta data walas saat pindah kelas setingkat', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $period = AcademicPeriod::active();
    $c7a = Classroom::query()->where('academic_period_id', $period->id)->where('name', 'VII A')->firstOrFail();
    $c7b = Classroom::query()->create([
        'academic_period_id' => $period->id,
        'curriculum_id' => $c7a->curriculum_id,
        'grade_level' => 'VII',
        'name' => 'VII B',
    ]);
    $c9a = Classroom::query()->where('academic_period_id', $period->id)->where('name', 'IX A')->firstOrFail();

    $enrollment = StudentEnrollment::query()
        ->where('academic_period_id', $period->id)
        ->where('classroom_id', $c7a->id)
        ->where('is_active', true)
        ->with('student')
        ->firstOrFail();
    $student = $enrollment->student;

    // 1. Form Ubah Data Santri tidak menampilkan dropdown rombel saat santri sudah punya rombel aktif
    $this->actingAs($proktor)
        ->get(route('students.edit', $student))
        ->assertOk()
        ->assertSee('Pindah Kelas')
        ->assertDontSee('name="classroom_id"', false);

    // 2. Mencoba bypass mengubah classroom_id lewat PUT /santri/{id} ditolak
    $this->actingAs($proktor)
        ->put(route('students.update', $student), [
            'nis' => $student->nis,
            'nisn' => $student->nisn,
            'name' => $student->name,
            'gender' => $student->gender,
            'classroom_id' => $c9a->id,
        ])
        ->assertSessionHasErrors('classroom_id');

    expect($enrollment->fresh()->classroom_id)->toBe($c7a->id);

    // 3. Siapkan nilai mapel dan data wali kelas pada VII A & assignment paralel di VII B
    $fiqih = Subject::query()->where('code', 'FQH')->firstOrFail();
    $assign7a = TeachingAssignment::query()
        ->where('classroom_id', $c7a->id)
        ->where('subject_id', $fiqih->id)
        ->firstOrFail();
    $assign7b = TeachingAssignment::query()->create([
        'academic_period_id' => $period->id,
        'classroom_id' => $c7b->id,
        'subject_id' => $fiqih->id,
        'teacher_id' => $assign7a->teacher_id,
        'weekly_hours' => 2,
        'weight_nh' => 70,
        'weight_pts' => 0,
        'weight_pas' => 30,
        'status' => 'draft',
    ]);

    $sum7a = SumatifAssessment::query()->firstOrCreate(
        ['teaching_assignment_id' => $assign7a->id, 'title' => 'Sumatif 1'],
        ['sort_order' => 1],
    );
    $sum7b = SumatifAssessment::query()->firstOrCreate(
        ['teaching_assignment_id' => $assign7b->id, 'title' => 'Sumatif 1'],
        ['sort_order' => 1],
    );
    SumatifScore::query()->updateOrCreate(
        ['sumatif_assessment_id' => $sum7a->id, 'student_id' => $student->id],
        ['score' => 88],
    );
    TermExamScore::query()->updateOrCreate(
        ['teaching_assignment_id' => $assign7a->id, 'student_id' => $student->id],
        ['pts_score' => 85, 'pas_score' => 90],
    );
    FinalGrade::query()->updateOrCreate(
        ['teaching_assignment_id' => $assign7a->id, 'student_id' => $student->id],
        ['rph' => 88, 'pts' => 85, 'pas' => 90, 'hpa' => 89, 'predicate' => 'A', 'is_passed' => true],
    );

    $attendance = StudentAttendance::query()->updateOrCreate(
        ['academic_period_id' => $period->id, 'student_id' => $student->id],
        ['classroom_id' => $c7a->id, 'sick' => 1, 'permission' => 0, 'absent' => 0],
    );
    $personality = StudentPersonality::query()->updateOrCreate(
        ['academic_period_id' => $period->id, 'student_id' => $student->id],
        ['classroom_id' => $c7a->id, 'ibadah' => 85, 'akhlaq' => 85, 'kerajinan' => 85, 'kedisiplinan' => 85, 'kerapihan' => 85, 'kebersihan' => 85],
    );
    $note = StudentHomeroomNote::query()->updateOrCreate(
        ['academic_period_id' => $period->id, 'student_id' => $student->id],
        ['classroom_id' => $c7a->id, 'note' => 'Tetap semangat belajar.', 'promotion_status' => 'auto'],
    );
    $achievement = StudentAchievement::query()->create([
        'academic_period_id' => $period->id,
        'classroom_id' => $c7a->id,
        'student_id' => $student->id,
        'type' => 'Akademik',
        'title' => 'Juara 1 Tahfidz',
        'year' => '2025',
    ]);

    // 4. Pindah kelas VII A -> VII B memindahkan enrollment, data walas, dan nilai mapel setingkat
    $this->actingAs($proktor)
        ->post(route('students.transfers.store'), [
            'student_id' => $student->id,
            'to_classroom_id' => $c7b->id,
            'transfer_date' => '2025-11-10',
            'reason' => 'Penyeimbangan rombel paralel',
        ])
        ->assertRedirect(route('students.transfers'));

    expect($enrollment->fresh()->classroom_id)->toBe($c7b->id)
        ->and($attendance->fresh()->classroom_id)->toBe($c7b->id)
        ->and($personality->fresh()->classroom_id)->toBe($c7b->id)
        ->and($note->fresh()->classroom_id)->toBe($c7b->id)
        ->and($achievement->fresh()->classroom_id)->toBe($c7b->id)
        ->and(SumatifScore::query()->where('sumatif_assessment_id', $sum7b->id)->where('student_id', $student->id)->value('score'))->toBe(88)
        ->and(TermExamScore::query()->where('teaching_assignment_id', $assign7b->id)->where('student_id', $student->id)->value('pas_score'))->toBe(90)
        ->and(FinalGrade::query()->where('teaching_assignment_id', $assign7b->id)->where('student_id', $student->id)->value('hpa'))->toBe(89);
});

it('mengizinkan koreksi rombel salah input di ubah data hanya selama santri belum memiliki nilai atau catatan akademik', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $period = AcademicPeriod::active();
    $c8a = Classroom::query()->where('academic_period_id', $period->id)->where('name', 'VIII A')->firstOrFail();
    $c9a = Classroom::query()->where('academic_period_id', $period->id)->where('name', 'IX A')->firstOrFail();

    $ridwan = Student::query()->create([
        'nis' => '2026777',
        'nisn' => '0126777001',
        'name' => 'Ridwan Salah Rombel',
        'gender' => 'L',
        'status' => 'active',
    ]);
    $enrollment = StudentEnrollment::query()->create([
        'academic_period_id' => $period->id,
        'classroom_id' => $c9a->id,
        'student_id' => $ridwan->id,
        'is_active' => true,
    ]);

    // Belum ada nilai/absensi -> form Ubah Data mengizinkan koreksi IX A -> VIII A
    $this->actingAs($proktor)
        ->get(route('students.edit', $ridwan))
        ->assertOk()
        ->assertSee('name="classroom_id"', false);

    $this->actingAs($proktor)
        ->put(route('students.update', $ridwan), [
            'nis' => $ridwan->nis,
            'nisn' => $ridwan->nisn,
            'name' => $ridwan->name,
            'gender' => $ridwan->gender,
            'classroom_id' => $c8a->id,
        ])
        ->assertRedirect(route('students.show', $ridwan));

    expect($enrollment->fresh()->classroom_id)->toBe($c8a->id);

    // Setelah ada data akademik (misal absensi), perubahan rombel lewat Ubah Data otomatis terkunci
    StudentAttendance::query()->create([
        'academic_period_id' => $period->id,
        'classroom_id' => $c8a->id,
        'student_id' => $ridwan->id,
        'sick' => 1,
        'permission' => 0,
        'absent' => 0,
    ]);

    $this->actingAs($proktor)
        ->get(route('students.edit', $ridwan))
        ->assertOk()
        ->assertDontSee('name="classroom_id"', false);

    $this->actingAs($proktor)
        ->put(route('students.update', $ridwan), [
            'nis' => $ridwan->nis,
            'nisn' => $ridwan->nisn,
            'name' => $ridwan->name,
            'gender' => $ridwan->gender,
            'classroom_id' => $c9a->id,
        ])
        ->assertSessionHasErrors('classroom_id');

    expect($enrollment->fresh()->classroom_id)->toBe($c8a->id);
});

it('mewajibkan NISN dan mengizinkan NIS dikosongkan saat tambah maupun ubah data santri', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $c7a = Classroom::query()->where('name', 'VII A')->firstOrFail();

    // Tambah santri tanpa NISN -> ditolak
    $this->actingAs($proktor)
        ->post(route('students.store'), [
            'nis' => '2026555',
            'nisn' => '',
            'name' => 'Santri Tanpa NISN',
            'gender' => 'L',
            'classroom_id' => $c7a->id,
        ])
        ->assertSessionHasErrors('nisn');

    // Tambah santri tanpa NIS tetapi NISN diisi -> berhasil
    $this->actingAs($proktor)
        ->post(route('students.store'), [
            'nis' => '',
            'nisn' => '0129998877',
            'name' => 'Santri NISN Saja',
            'gender' => 'P',
            'classroom_id' => $c7a->id,
        ])
        ->assertRedirect(route('students.index', ['rombel' => $c7a->id]));

    $created = Student::query()->where('nisn', '0129998877')->firstOrFail();
    expect($created->nis)->toBeNull()
        ->and($created->name)->toBe('Santri NISN Saja');

    // Ubah data santri: kosongkan NISN -> ditolak
    $this->actingAs($proktor)
        ->put(route('students.update', $created), [
            'nis' => '',
            'nisn' => '',
            'name' => 'Santri NISN Saja',
            'gender' => 'P',
        ])
        ->assertSessionHasErrors('nisn');

    // Ubah data santri tetap tanpa NIS dengan NISN valid -> berhasil
    $this->actingAs($proktor)
        ->put(route('students.update', $created), [
            'nis' => '',
            'nisn' => '0129998877',
            'name' => 'Santri NISN Diperbarui',
            'gender' => 'P',
        ])
        ->assertRedirect(route('students.show', $created));

    expect($created->fresh()->nis)->toBeNull()
        ->and($created->fresh()->name)->toBe('Santri NISN Diperbarui');
});
