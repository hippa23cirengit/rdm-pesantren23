<?php

use App\Models\User;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\Curriculum;
use App\Modules\Academic\Models\Subject;
use App\Modules\Academic\Models\SubjectGroup;
use App\Modules\Academic\Models\TeachingAssignment;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('mengelola master kurikulum di halaman mapel serta melarang hapus kurikulum yang masih digunakan', function () {
    $this->seed();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();

    $defaultCurriculum = Curriculum::defaultCurriculum();
    expect($defaultCurriculum)->not->toBeNull()
        ->and($defaultCurriculum?->name)->toBe('Kurikulum Merdeka');

    $this->actingAs($proktor)
        ->get(route('academic.subjects', ['tab' => 'kurikulum']))
        ->assertOk()
        ->assertSee('Master Kurikulum')
        ->assertSee('Kurikulum Merdeka');

    // Kurikulum default yang sudah dipakai kelompok/mapel/rombel tidak dapat dihapus
    $this->actingAs($proktor)
        ->delete(route('academic.curriculums.destroy', $defaultCurriculum))
        ->assertSessionHasErrors('curriculum');

    // Tambah kurikulum baru
    $this->actingAs($proktor)
        ->post(route('academic.curriculums.store'), [
            'code' => 'KMA-2030',
            'name' => 'Kurikulum Pesantren Baru',
            'is_default' => '0',
        ])
        ->assertRedirect(route('academic.subjects', ['tab' => 'kurikulum']));

    $newCurriculum = Curriculum::query()->where('code', 'KMA-2030')->firstOrFail();

    // Ubah kurikulum & jadikan default
    $this->actingAs($proktor)
        ->put(route('academic.curriculums.update', $newCurriculum), [
            'code' => 'KPB-2030',
            'name' => 'Kurikulum Pesantren Moderat',
            'is_default' => '1',
        ])
        ->assertRedirect(route('academic.subjects', ['tab' => 'kurikulum']));

    expect($newCurriculum->fresh()->code)->toBe('KPB-2030')
        ->and($newCurriculum->fresh()->is_default)->toBeTrue()
        ->and($defaultCurriculum->fresh()->is_default)->toBeFalse();

    // Hapus kurikulum kosong yang tidak default
    $empty = Curriculum::query()->create(['code' => 'TMP', 'name' => 'Kurikulum Sementara', 'is_default' => false]);
    $this->actingAs($proktor)
        ->delete(route('academic.curriculums.destroy', $empty))
        ->assertRedirect(route('academic.subjects', ['tab' => 'kurikulum']));
    expect(Curriculum::query()->find($empty->id))->toBeNull();
});

it('memisahkan kelompok dan mapel per kurikulum dengan kode mapel sama serta menyaring mapel pengampu sesuai kurikulum rombel', function () {
    $this->seed();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();

    $kurMed = Curriculum::defaultCurriculum();
    $kurBaru = Curriculum::query()->create([
        'code' => 'KBARU',
        'name' => 'Kurikulum Pengganti',
        'is_default' => false,
    ]);

    // Tambah kelompok & mapel pada Kurikulum Baru memakai nama kelompok & kode FQH-7 yang sama
    $this->actingAs($proktor)
        ->post(route('academic.subject-groups.store'), [
            'curriculum_id' => $kurBaru->id,
            'name' => "Al-Ulum Asy-Syar'iyyah",
            'sort_order' => 1,
        ])
        ->assertRedirect(route('academic.subjects', ['tab' => 'kelompok', 'kurikulum' => $kurBaru->id]));

    $groupBaru = SubjectGroup::query()->where('curriculum_id', $kurBaru->id)->firstOrFail();

    $this->actingAs($proktor)
        ->post(route('academic.subjects.store'), [
            'curriculum_id' => $kurBaru->id,
            'subject_group_id' => $groupBaru->id,
            'code' => 'FQH',
            'name' => 'Fiqih Lanjutan',
            'grade_levels' => ['VII'],
            'kkm_by_level' => ['VII' => 78],
        ])
        ->assertRedirect(route('academic.subjects', ['kurikulum' => $kurBaru->id]));

    $subjectBaru = Subject::query()
        ->where('curriculum_id', $kurBaru->id)
        ->where('code', 'FQH')
        ->firstOrFail();

    expect($subjectBaru->name)->toBe('Fiqih Lanjutan')
        ->and(Subject::query()->where('curriculum_id', $kurMed->id)->where('code', 'FQH')->value('name'))->toBe('Fiqih');

    // Filter halaman mapel menampilkan hanya mapel kurikulum yang dipilih
    $this->actingAs($proktor)
        ->get(route('academic.subjects', ['kurikulum' => $kurBaru->id]))
        ->assertOk()
        ->assertSee('Fiqih Lanjutan')
        ->assertDontSee('Bahasa Arab');

    // Buat rombel VII B memakai Kurikulum Baru & cek halaman Mengajar hanya menawarkan mapel Kurikulum Baru
    $this->actingAs($proktor)
        ->post(route('academic.classrooms.store'), [
            'grade_level' => 'VII',
            'name' => 'VII B',
            'curriculum_id' => $kurBaru->id,
        ])
        ->assertRedirect(route('academic.classrooms'));

    $c7b = Classroom::query()->where('name', 'VII B')->firstOrFail();
    expect($c7b->curriculum_id)->toBe($kurBaru->id);

    $this->actingAs($proktor)
        ->get(route('academic.assignments', ['kelas' => $c7b->id]))
        ->assertOk()
        ->assertSee('Fiqih Lanjutan')
        ->assertDontSee('Aqidah Akhlaq');
});

it('mewariskan kurikulum per angkatan saat buka tahun ajaran baru dan membawa kurikulum rombel saat pindah semester', function () {
    $this->seed();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();

    $kurMed = Curriculum::defaultCurriculum();
    $kurBaru = Curriculum::query()->create([
        'code' => 'K2030',
        'name' => 'Kurikulum Nasional 2030',
        'is_default' => false,
    ]);
    $groupBaru = SubjectGroup::query()->create([
        'curriculum_id' => $kurBaru->id,
        'name' => 'Kelompok Baru',
        'sort_order' => 1,
    ]);
    $subjectBaru = Subject::query()->create([
        'curriculum_id' => $kurBaru->id,
        'subject_group_id' => $groupBaru->id,
        'code' => 'FQH',
        'name' => 'Fiqih Baru 7',
    ]);
    $subjectBaru->gradeLevels()->create([
        'grade_level' => 'VII',
        'kkm' => 75,
    ]);

    // 1. Pindah 2025/2026 Ganjil -> Genap membawa curriculum_id rombel
    $this->actingAs($proktor)
        ->post(route('academic.periods.switch-semester'), ['semester' => 'genap'])
        ->assertRedirect(route('academic.index'));

    $p25Genap = AcademicPeriod::active();
    $c7a25 = Classroom::query()->where('academic_period_id', $p25Genap->id)->where('name', 'VII A')->firstOrFail();
    $c8a25 = Classroom::query()->where('academic_period_id', $p25Genap->id)->where('name', 'VIII A')->firstOrFail();
    $c9a25 = Classroom::query()->where('academic_period_id', $p25Genap->id)->where('name', 'IX A')->firstOrFail();
    expect($c7a25->curriculum_id)->toBe($kurMed->id);

    // 2. Daftarkan 2026/2027 dan Buka TA 2026/2027: VII A mulai pakai Kurikulum Baru, VIII A & IX A tetap KurMed
    $this->actingAs($proktor)
        ->post(route('academic.periods.master.store'), ['academic_year' => '2026/2027', 'semester' => 'ganjil'])
        ->assertRedirect(route('academic.index', ['tab' => 'tahun-pelajaran']));

    $this->actingAs($proktor)
        ->post(route('academic.periods.transition'), [
            'academic_year' => '2026/2027',
            'confirm_academic_year' => '2026/2027',
            'semester' => 'ganjil',
            'curriculums' => [
                $c7a25->id => $kurBaru->id,
                $c8a25->id => $kurMed->id,
                $c9a25->id => $kurMed->id,
            ],
            'copy_assignments' => '1',
        ])
        ->assertRedirect(route('academic.index'));

    $p26Ganjil = AcademicPeriod::active();
    $c7a26 = Classroom::query()->where('academic_period_id', $p26Ganjil->id)->where('name', 'VII A')->firstOrFail();
    $c8a26 = Classroom::query()->where('academic_period_id', $p26Ganjil->id)->where('name', 'VIII A')->firstOrFail();
    $c9a26 = Classroom::query()->where('academic_period_id', $p26Ganjil->id)->where('name', 'IX A')->firstOrFail();

    expect($c7a26->curriculum_id)->toBe($kurBaru->id)
        ->and($c8a26->curriculum_id)->toBe($kurMed->id)
        ->and($c9a26->curriculum_id)->toBe($kurMed->id)
        ->and(TeachingAssignment::query()->where('classroom_id', $c7a26->id)->count())->toBe(0)
        ->and(TeachingAssignment::query()->where('classroom_id', $c8a26->id)->count())->toBeGreaterThan(0);

    // 3. Pindah 2026/2027 Ganjil -> Genap, lalu buka 2027/2028 tanpa override curriculums -> VIII A otomatis mewarisi Kurikulum Baru dari VII A (2026/2027)!
    $this->actingAs($proktor)
        ->post(route('academic.periods.switch-semester'), ['semester' => 'genap'])
        ->assertRedirect(route('academic.index'));

    $this->actingAs($proktor)
        ->post(route('academic.periods.master.store'), ['academic_year' => '2027/2028', 'semester' => 'ganjil'])
        ->assertRedirect(route('academic.index', ['tab' => 'tahun-pelajaran']));

    $this->actingAs($proktor)
        ->post(route('academic.periods.transition'), [
            'academic_year' => '2027/2028',
            'confirm_academic_year' => '2027/2028',
            'semester' => 'ganjil',
            'copy_assignments' => '1',
        ])
        ->assertRedirect(route('academic.index'));

    $p27Ganjil = AcademicPeriod::active();
    $c8a27 = Classroom::query()->where('academic_period_id', $p27Ganjil->id)->where('name', 'VIII A')->firstOrFail();
    $c9a27 = Classroom::query()->where('academic_period_id', $p27Ganjil->id)->where('name', 'IX A')->firstOrFail();

    expect($c8a27->curriculum_id)->toBe($kurBaru->id)
        ->and($c9a27->curriculum_id)->toBe($kurMed->id);
});

it('melarang ubah tingkat mapel terpakai, ubah kurikulum rombel terpakai, dan simpan pengampu lintas tingkat atau kurikulum', function () {
    $this->seed();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $guru = User::query()->where('email', 'guru@contoh.test')->firstOrFail();

    $kurMed = Curriculum::defaultCurriculum();
    $kurLain = Curriculum::query()->create([
        'code' => 'KLAIN',
        'name' => 'Kurikulum Pembanding',
        'is_default' => false,
    ]);

    $c7a = Classroom::query()->where('name', 'VII A')->firstOrFail();
    $fqh = Subject::query()->where('code', 'FQH')->with('gradeLevels')->firstOrFail();
    $mtk = Subject::query()->where('code', 'MTK')->with('gradeLevels')->firstOrFail();

    // 1. Ditolak hapus tingkat VII dari mapel FQH karena sudah dipakai di teaching_assignments VII A
    $this->actingAs($proktor)
        ->put(route('academic.subjects.update', $fqh), [
            'curriculum_id' => $fqh->curriculum_id,
            'subject_group_id' => $fqh->subject_group_id,
            'code' => $fqh->code,
            'name' => $fqh->name,
            'grade_levels' => ['VIII', 'IX'],
            'kkm_by_level' => ['VIII' => 75, 'IX' => 78],
        ])
        ->assertSessionHasErrors('grade_levels');

    expect($fqh->fresh()->supportsGradeLevel('VII'))->toBeTrue();

    // Mengubah nama & KKM mapel yang sudah dipakai tetap diperbolehkan
    $this->actingAs($proktor)
        ->put(route('academic.subjects.update', $fqh), [
            'curriculum_id' => $fqh->curriculum_id,
            'subject_group_id' => $fqh->subject_group_id,
            'code' => $fqh->code,
            'name' => 'Fiqih Ibadah',
            'grade_levels' => ['VII', 'VIII', 'IX'],
            'kkm_by_level' => ['VII' => 78, 'VIII' => 75, 'IX' => 78],
        ])
        ->assertRedirect();

    expect($fqh->fresh()->name)->toBe('Fiqih Ibadah')
        ->and($fqh->fresh()->kkmForGrade('VII'))->toBe(78);

    // 2. Ditolak ubah kurikulum rombel VII A karena sudah punya penugasan mengajar
    $this->actingAs($proktor)
        ->put(route('academic.classrooms.homerooms.update'), [
            'homerooms' => [$c7a->id => $c7a->homeroom_teacher_id],
            'curriculums' => [$c7a->id => $kurLain->id],
        ])
        ->assertSessionHasErrors('curriculums');

    expect($c7a->fresh()->curriculum_id)->toBe($kurMed->id);

    // 3. Ditolak simpan pengampu untuk mapel khusus VII (MTK) ke rombel tingkat VIII (VIII A)
    $c8a = Classroom::query()->where('name', 'VIII A')->firstOrFail();
    $this->actingAs($proktor)
        ->put(route('academic.assignments.update'), [
            'classroom_id' => $c8a->id,
            'teachers' => [$mtk->id => $guru->id],
        ])
        ->assertSessionHasErrors('teachers');

    expect(TeachingAssignment::query()->where('classroom_id', $c8a->id)->where('subject_id', $mtk->id)->exists())->toBeFalse();
});
