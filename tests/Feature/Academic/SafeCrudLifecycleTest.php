<?php

use App\Models\User;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\Curriculum;
use App\Modules\Academic\Models\Subject;
use App\Modules\Academic\Models\SubjectGroup;
use App\Modules\Homeroom\Models\Extracurricular;
use App\Modules\Homeroom\Models\StudentExtracurricular;
use App\Modules\Students\Models\Student;
use App\Modules\Students\Models\StudentEnrollment;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('mengedit nama, tingkat, kurikulum, wali kelas rombel kosong serta melindungi tingkat/kurikulum rombel yang sudah dipakai', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $period = AcademicPeriod::active();
    $defaultCurriculum = Curriculum::defaultCurriculum();
    $altCurriculum = Curriculum::query()->create(['code' => 'K13-UJI', 'name' => 'Kurikulum 2013 Uji', 'is_default' => false]);
    $teacherA = User::factory()->create(['is_active' => true]);
    $teacherB = User::factory()->create(['is_active' => true]);

    // Rombel baru yang masih kosong: boleh ubah nama, tingkat, kurikulum, dan wali kelas
    $emptyClassroom = Classroom::query()->create([
        'academic_period_id' => $period->id,
        'curriculum_id' => $defaultCurriculum->id,
        'grade_level' => 'VII',
        'name' => 'VII Salah',
        'homeroom_teacher_id' => $teacherA->id,
    ]);

    $this->actingAs($proktor)
        ->get(route('academic.classrooms.edit', $emptyClassroom))
        ->assertOk()
        ->assertSee('Ubah Rombongan Belajar')
        ->assertSee('VII Salah');

    $this->actingAs($proktor)
        ->put(route('academic.classrooms.update', $emptyClassroom), [
            'grade_level' => 'VIII',
            'name' => 'VIII B',
            'curriculum_id' => $altCurriculum->id,
            'homeroom_teacher_id' => $teacherB->id,
        ])
        ->assertRedirect(route('academic.classrooms'));

    $emptyClassroom->refresh();
    expect($emptyClassroom->name)->toBe('VIII B')
        ->and($emptyClassroom->grade_level)->toBe('VIII')
        ->and((int) $emptyClassroom->curriculum_id)->toBe($altCurriculum->id)
        ->and((int) $emptyClassroom->homeroom_teacher_id)->toBe($teacherB->id)
        ->and($teacherB->fresh()->roles->pluck('slug'))->toContain('wali_kelas')
        ->and($teacherA->fresh()->roles->pluck('slug'))->not->toContain('wali_kelas');

    // Rombel VII A yang sudah memiliki penugasan guru: nama boleh diubah, tetapi tingkat/kurikulum ditolak
    $usedClassroom = Classroom::query()->where('name', 'VII A')->firstOrFail();

    $this->actingAs($proktor)
        ->put(route('academic.classrooms.update', $usedClassroom), [
            'grade_level' => 'VIII',
            'name' => 'VII A',
            'curriculum_id' => $usedClassroom->curriculum_id,
            'homeroom_teacher_id' => $usedClassroom->homeroom_teacher_id,
        ])
        ->assertSessionHasErrors('classroom');

    $this->actingAs($proktor)
        ->put(route('academic.classrooms.update', $usedClassroom), [
            'grade_level' => 'VII',
            'name' => 'VII A Utama',
            'curriculum_id' => $usedClassroom->curriculum_id,
            'homeroom_teacher_id' => $usedClassroom->homeroom_teacher_id,
        ])
        ->assertRedirect(route('academic.classrooms'));

    expect($usedClassroom->fresh()->name)->toBe('VII A Utama');
});

it('menghapus rombel kosong dan menolak hapus rombel yang sudah memiliki santri atau penugasan mapel', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $period = AcademicPeriod::active();
    $curriculum = Curriculum::defaultCurriculum();
    $teacher = User::factory()->create(['is_active' => true]);

    $emptyClassroom = Classroom::query()->create([
        'academic_period_id' => $period->id,
        'curriculum_id' => $curriculum->id,
        'grade_level' => 'VII',
        'name' => 'VII Kosong',
        'homeroom_teacher_id' => $teacher->id,
    ]);

    $this->actingAs($proktor)
        ->delete(route('academic.classrooms.destroy', $emptyClassroom))
        ->assertRedirect(route('academic.classrooms'));

    expect(Classroom::query()->find($emptyClassroom->id))->toBeNull()
        ->and($teacher->fresh()->roles->pluck('slug'))->not->toContain('wali_kelas');

    // Rombel VII A yang sudah terisi santri & penugasan ditolak hapus
    $usedClassroom = Classroom::query()->where('name', 'VII A')->firstOrFail();
    $this->actingAs($proktor)
        ->delete(route('academic.classrooms.destroy', $usedClassroom))
        ->assertSessionHasErrors('classroom');

    expect(Classroom::query()->find($usedClassroom->id))->not->toBeNull();
});

it('menghapus mata pelajaran yang belum dipakai dan menolak hapus mapel yang sudah memiliki penugasan', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $group = SubjectGroup::query()->firstOrFail();

    $unusedSubject = Subject::query()->create([
        'curriculum_id' => $group->curriculum_id,
        'subject_group_id' => $group->id,
        'code' => 'TMP',
        'name' => 'Mapel Uji Hapus',
    ]);
    $unusedSubject->gradeLevels()->create(['grade_level' => 'VII', 'kkm' => 75]);

    $this->actingAs($proktor)
        ->delete(route('academic.subjects.destroy', $unusedSubject))
        ->assertRedirect(route('academic.subjects'));

    expect(Subject::query()->find($unusedSubject->id))->toBeNull()
        ->and($unusedSubject->gradeLevels()->exists())->toBeFalse();

    // Mapel FQH yang sudah dipakai di penugasan ditolak hapus
    $usedSubject = Subject::query()->where('code', 'FQH')->firstOrFail();
    $this->actingAs($proktor)
        ->delete(route('academic.subjects.destroy', $usedSubject))
        ->assertSessionHasErrors('subject');

    expect(Subject::query()->find($usedSubject->id))->not->toBeNull();
});

it('mengeluarkan peserta ekstrakurikuler oleh pembina terkait dan menolak pembina lain', function () {
    $this->seed();

    $pembinaPramuka = User::query()->where('email', 'guru@contoh.test')->firstOrFail();
    $bukanPembina = User::query()->where('email', 'guru.admin@contoh.test')->firstOrFail();
    $pramuka = Extracurricular::query()->where('name', 'Pramuka')->firstOrFail();
    $record = StudentExtracurricular::query()->where('extracurricular_id', $pramuka->id)->firstOrFail();

    // Pembina lain (meski admin) ditolak mengeluarkan peserta Pramuka
    $this->actingAs($bukanPembina)
        ->delete(route('homeroom.extracurricular-duty.remove', [$pramuka, $record]))
        ->assertForbidden();

    expect(StudentExtracurricular::query()->find($record->id))->not->toBeNull();

    // Pembina Pramuka ditolak menghapus peserta milik ekstrakurikuler lain (mismatch ID -> 404)
    $tahfidzRecord = StudentExtracurricular::query()
        ->where('extracurricular_id', '!=', $pramuka->id)
        ->firstOrFail();

    $this->actingAs($pembinaPramuka)
        ->delete(route('homeroom.extracurricular-duty.remove', [$pramuka, $tahfidzRecord]))
        ->assertNotFound();

    expect(StudentExtracurricular::query()->find($tahfidzRecord->id))->not->toBeNull();

    // Pembina Pramuka berhasil mengeluarkan peserta
    $this->actingAs($pembinaPramuka)
        ->delete(route('homeroom.extracurricular-duty.remove', [$pramuka, $record]))
        ->assertRedirect(route('homeroom.extracurricular-duty', ['ekskul' => $pramuka->id]));

    expect(StudentExtracurricular::query()->find($record->id))->toBeNull();
});

it('menghapus santri baru tanpa riwayat akademik dan menolak hapus santri yang sudah memiliki nilai atau riwayat', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $period = AcademicPeriod::active();
    $c7a = Classroom::query()->where('name', 'VII A')->firstOrFail();

    // Santri salah input tanpa nilai/absensi/ekskul/catatan/mutasi -> boleh dihapus bersih
    $freshStudent = Student::query()->create([
        'nis' => '2025999',
        'name' => 'Santri Salah Input',
        'gender' => 'L',
        'status' => 'active',
    ]);
    StudentEnrollment::query()->create([
        'academic_period_id' => $period->id,
        'student_id' => $freshStudent->id,
        'classroom_id' => $c7a->id,
        'is_active' => true,
    ]);

    $this->actingAs($proktor)
        ->delete(route('students.destroy', $freshStudent))
        ->assertRedirect(route('students.index'));

    expect(Student::query()->find($freshStudent->id))->toBeNull()
        ->and(StudentEnrollment::query()->where('student_id', $freshStudent->id)->exists())->toBeFalse();

    // Santri Ahmad Fulan yang sudah memiliki nilai/absensi -> ditolak hapus
    $usedStudent = Student::query()->where('nis', '2025001')->firstOrFail();
    $this->actingAs($proktor)
        ->delete(route('students.destroy', $usedStudent))
        ->assertSessionHasErrors('student');

    expect(Student::query()->find($usedStudent->id))->not->toBeNull();
});

it('menghapus akun guru kosong dan menolak hapus super admin, akun sendiri, atau akun dengan penugasan aktif', function () {
    $this->seed();

    $superadmin = User::query()->where('nuptk', User::SUPERADMIN_NUPTK)->firstOrFail();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $guruAktif = User::query()->where('email', 'guru@contoh.test')->firstOrFail();

    // Akun baru tanpa penugasan -> boleh dihapus
    $unusedUser = User::factory()->create(['name' => 'Staf Salah Input', 'is_active' => true]);
    $this->actingAs($proktor)
        ->delete(route('users.destroy', $unusedUser))
        ->assertRedirect(route('users.index'));

    expect(User::query()->find($unusedUser->id))->toBeNull();

    // Super Admin terkunci -> ditolak hapus
    $this->actingAs($proktor)
        ->delete(route('users.destroy', $superadmin))
        ->assertSessionHasErrors('user');
    expect(User::query()->find($superadmin->id))->not->toBeNull();

    // Akun diri sendiri -> ditolak hapus
    $this->actingAs($proktor)
        ->delete(route('users.destroy', $proktor))
        ->assertSessionHasErrors('user');
    expect(User::query()->find($proktor->id))->not->toBeNull();

    // Akun guru yang masih menjadi wali kelas/pengampu/pembina -> ditolak hapus
    $this->actingAs($proktor)
        ->delete(route('users.destroy', $guruAktif))
        ->assertSessionHasErrors('user');
    expect(User::query()->find($guruAktif->id))->not->toBeNull();
});

it('menampilkan aksi edit dan hapus aman di UI serta menolak akses dari guru non-admin', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $guru = User::query()->where('email', 'guru@contoh.test')->firstOrFail();
    $c7a = Classroom::query()->where('name', 'VII A')->firstOrFail();
    $fqh = Subject::query()->where('code', 'FQH')->firstOrFail();
    $s1 = Student::query()->where('nis', '2025001')->firstOrFail();

    $this->actingAs($proktor)->get(route('academic.classrooms'))
        ->assertOk()
        ->assertSee('Ubah Rombel');
    $this->actingAs($proktor)->get(route('academic.subjects'))
        ->assertOk()
        ->assertSee('Ubah Mapel');
    $this->actingAs($proktor)->get(route('students.index'))
        ->assertOk()
        ->assertSee('Hapus Santri');
    $this->actingAs($proktor)->get(route('users.index'))
        ->assertOk()
        ->assertSee('Hapus Akun');
    $this->actingAs($guru)->get(route('homeroom.extracurricular-duty'))
        ->assertOk()
        ->assertSee('Keluarkan');

    // Guru murni ditolak mengakses aksi hapus/edit master lembaga, santri, dan pengguna
    $this->actingAs($guru)->get(route('academic.classrooms.edit', $c7a))->assertForbidden();
    $this->actingAs($guru)->delete(route('academic.classrooms.destroy', $c7a))->assertForbidden();
    $this->actingAs($guru)->delete(route('academic.subjects.destroy', $fqh))->assertForbidden();
    $this->actingAs($guru)->delete(route('students.destroy', $s1))->assertForbidden();
    $this->actingAs($guru)->delete(route('users.destroy', $proktor))->assertForbidden();
});
