<?php

use App\Models\User;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\Subject;
use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Academic\Queries\AcademicQuery;
use App\Modules\AccessControl\Models\Role;
use App\Modules\Grading\Queries\GradingQuery;
use App\Modules\Homeroom\Models\Extracurricular;
use App\Modules\Homeroom\Queries\HomeroomQuery;
use App\Modules\Students\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('mengecualikan akun sistem super admin dari dropdown wali kelas, pengampu, dan pembina ekstrakurikuler', function () {
    $this->seed();

    $superadmin = User::query()->where('nuptk', User::SUPERADMIN_NUPTK)->firstOrFail();
    $guruAdmin = User::query()->where('email', 'guru.admin@contoh.test')->firstOrFail();
    $guruSalman = User::query()->where('email', 'guru@contoh.test')->firstOrFail();

    $academicTeachers = app(AcademicQuery::class)->get()['teachers'];
    $homeroomTeachers = app(HomeroomQuery::class)->get()['teachers'];

    expect($academicTeachers->pluck('id')->all())
        ->not->toContain($superadmin->id)
        ->toContain($guruAdmin->id)
        ->toContain($guruSalman->id);

    expect($homeroomTeachers->pluck('id')->all())
        ->not->toContain($superadmin->id)
        ->toContain($guruAdmin->id)
        ->toContain($guruSalman->id);
});

it('menolak penugasan akun sistem super admin sebagai wali kelas, guru pengampu, dan pembina ekstrakurikuler', function () {
    $this->seed();

    $superadmin = User::query()->where('nuptk', User::SUPERADMIN_NUPTK)->firstOrFail();
    $c7a = Classroom::query()->where('name', 'VII A')->firstOrFail();
    $fqh = Subject::query()->where('code', 'FQH')->firstOrFail();
    $pramuka = Extracurricular::query()->where('name', 'Pramuka')->firstOrFail();

    // Tambah rombel dengan wali kelas Super Admin -> ditolak
    $this->actingAs($superadmin)
        ->post(route('academic.classrooms.store'), [
            'grade_level' => 'VII',
            'name' => 'VII Z',
            'homeroom_teacher_id' => $superadmin->id,
        ])
        ->assertSessionHasErrors('homeroom_teacher_id');

    // Ubah wali kelas rombel menjadi Super Admin -> ditolak
    $this->actingAs($superadmin)
        ->put(route('academic.classrooms.homerooms.update'), [
            'homerooms' => [$c7a->id => $superadmin->id],
        ])
        ->assertSessionHasErrors("homerooms.{$c7a->id}");

    // Tugaskan Super Admin sebagai guru pengampu -> ditolak
    $this->actingAs($superadmin)
        ->put(route('academic.assignments.update'), [
            'classroom_id' => $c7a->id,
            'teachers' => [$fqh->id => $superadmin->id],
        ])
        ->assertSessionHasErrors("teachers.{$fqh->id}");

    // Tambah ekstrakurikuler dengan pembina Super Admin -> ditolak
    $this->actingAs($superadmin)
        ->post(route('homeroom.extracurriculars.store'), [
            'name' => 'Klub Robotika',
            'coordinator_id' => $superadmin->id,
        ])
        ->assertSessionHasErrors('coordinator_id');

    // Perbarui pembina ekstrakurikuler menjadi Super Admin -> ditolak
    $this->actingAs($superadmin)
        ->put(route('homeroom.extracurriculars.update', $pramuka), [
            'name' => $pramuka->name,
            'coordinator_id' => $superadmin->id,
        ])
        ->assertSessionHasErrors('coordinator_id');
});

it('mencabut peran guru_mapel secara otomatis saat seluruh penugasan mengajar guru dikosongkan', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $c7a = Classroom::query()->where('name', 'VII A')->firstOrFail();
    $aqd = Subject::query()->where('code', 'AQD')->firstOrFail();
    $guruAdmin = User::query()->where('email', 'guru.admin@contoh.test')->firstOrFail();

    expect($guruAdmin->roles()->where('slug', 'guru_mapel')->exists())->toBeTrue();

    // Kosongkan satu-satunya penugasan mengajar Ustadz Hasan (AQD di VII A)
    $this->actingAs($proktor)
        ->put(route('academic.assignments.update'), [
            'classroom_id' => $c7a->id,
            'teachers' => [
                $aqd->id => null,
            ],
        ])
        ->assertRedirect();

    $guruAdmin->refresh();
    $guruAdmin->flushPermissionCache();

    expect($guruAdmin->roles()->where('slug', 'guru_mapel')->exists())->toBeFalse()
        ->and($guruAdmin->hasPermission('grading.scores.input'))->toBeFalse()
        ->and($guruAdmin->roles()->where('slug', 'admin')->exists())->toBeTrue();

    // Tombol Mode Guru tidak lagi muncul di dashboard admin
    $this->actingAs($guruAdmin)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Dashboard Admin')
        ->assertDontSee('Mode Guru');
});

it('mengisolasi cakupan mode guru untuk admin yang merangkap pengampu dari nilai guru lain, kelas wali lain, dan ekskul lain', function () {
    $this->seed();

    $guruAdmin = User::query()->where('email', 'guru.admin@contoh.test')->firstOrFail();
    $c7a = Classroom::query()->where('name', 'VII A')->firstOrFail();
    $fqh = Subject::query()->where('code', 'FQH')->firstOrFail();
    $pramuka = Extracurricular::query()->where('name', 'Pramuka')->firstOrFail();
    $s1 = Student::query()->where('nis', '2025001')->firstOrFail();

    // Penugasan FQH VII A milik Ustadz Salman (bukan Ustadz Hasan)
    $salmanAssignment = TeachingAssignment::query()
        ->where('classroom_id', $c7a->id)
        ->where('subject_id', $fqh->id)
        ->firstOrFail();

    // GradingQuery hanya memuat penugasan milik Ustadz Hasan sendiri (AQD), tidak memuat FQH milik guru lain
    $gradingData = app(GradingQuery::class)->get(user: $guruAdmin);
    expect($gradingData['assignments']->pluck('teacher_id')->unique()->all())->toBe([$guruAdmin->id])
        ->and($gradingData['assignments']->pluck('id')->all())->not->toContain($salmanAssignment->id);

    // Admin yang merangkap guru tetap ditolak mengubah bobot / mengirim nilai mapel milik guru lain
    $this->actingAs($guruAdmin)
        ->put(route('grading.weights.update', $salmanAssignment), [
            'weekly_hours' => 4,
            'weight_nh' => 50,
            'weight_pts' => 0,
            'weight_pas' => 50,
        ])
        ->assertForbidden();

    $this->actingAs($guruAdmin)
        ->post(route('grading.submit', $salmanAssignment))
        ->assertForbidden();

    // HomeroomQuery tidak fallback ke kelas wali lain maupun ekskul pembina lain
    $tahfidzEkskul = Extracurricular::query()->where('name', 'Tahfidz Club')->firstOrFail();
    $homeroomData = app(HomeroomQuery::class)->get(user: $guruAdmin, classroomId: $c7a->id, extracurricularId: $pramuka->id);
    expect($homeroomData['classroom'])->toBeNull()
        ->and($homeroomData['myExtracurriculars']->pluck('id')->all())->toBe([$tahfidzEkskul->id])
        ->and($homeroomData['activeExtracurricular']?->id)->toBe($tahfidzEkskul->id);

    // Admin yang bukan pembina Pramuka ditolak mendaftarkan santri pada tugas tambahan ekskul Pramuka
    $this->actingAs($guruAdmin)
        ->post(route('homeroom.extracurricular-duty.enroll', $pramuka), [
            'student_id' => $s1->id,
        ])
        ->assertForbidden();

    // Meski punya peran wali_kelas secara tidak sinkron tanpa kelas binaan, menu Wali Kelas tidak muncul di Mode Guru
    $guruAdmin->roles()->syncWithoutDetaching([Role::query()->where('slug', 'wali_kelas')->firstOrFail()->id]);
    $guruAdmin->flushPermissionCache();

    $this->actingAs($guruAdmin)
        ->post(route('workspace-mode.store'), ['mode' => 'guru'])
        ->assertRedirect(route('dashboard'));

    $this->actingAs($guruAdmin)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertDontSee('Wali Kelas (Kelas Binaan)');

    // Dan ditolak menyimpan absensi/catatan pada kelas wali milik guru lain
    $this->actingAs($guruAdmin)
        ->put(route('homeroom.attendance.save'), [
            'classroom_id' => $c7a->id,
            'attendances' => [$s1->id => ['sick' => 1, 'permission' => 0, 'absent' => 0]],
        ])
        ->assertForbidden();

    $this->actingAs($guruAdmin)
        ->put(route('homeroom.notes.save'), [
            'classroom_id' => $c7a->id,
            'notes' => [$s1->id => 'Catatan uji'],
        ])
        ->assertForbidden();
});
