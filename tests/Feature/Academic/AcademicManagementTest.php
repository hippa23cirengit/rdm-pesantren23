<?php

use App\Models\User;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\SchoolProfile;
use App\Modules\Academic\Models\Subject;
use App\Modules\Academic\Models\SubjectGroup;
use App\Modules\Academic\Models\TeachingAssignment;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('menyimpan profil madrasah dan pengaturan periode akademik ke database', function () {
    $this->seed();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();

    $this->actingAs($proktor)
        ->put(route('academic.school.update'), [
            'name' => 'MTs Contoh Terpadu',
            'nsm' => '121232049999',
            'npsn' => '20299999',
            'mudir' => 'Ustadz Mahmud Fulan',
            'mudir_nip' => '197501012005011001',
            'curriculum_head' => 'Ustadz Karim Fulan',
            'address' => 'Jl. Contoh No. 23',
            'phone' => '022-1234567',
        ])
        ->assertRedirect(route('academic.school'));

    expect(SchoolProfile::current()->name)->toBe('MTs Contoh Terpadu')
        ->and(SchoolProfile::current()->mudir)->toBe('Ustadz Mahmud Fulan')
        ->and(SchoolProfile::current()->mudir_nip)->toBe('197501012005011001');

    $this->actingAs($proktor)
        ->get(route('academic.school'))
        ->assertOk()
        ->assertSee('NIP Kepala Madrasah')
        ->assertSee('197501012005011001');

    $this->actingAs($proktor)
        ->post(route('academic.periods.store'), [
            'academic_year' => '2026/2027',
            'semester' => 'genap',
            'default_weight_nh' => 60,
            'default_weight_pts' => 10,
            'default_weight_pas' => 30,
            'min_attendance_percent' => 85,
            'max_unfinished_subjects' => 1,
            'min_attitude_score' => 75,
        ])
        ->assertRedirect(route('academic.index'));

    $activePeriod = AcademicPeriod::active();
    expect($activePeriod)->not->toBeNull()
        ->and($activePeriod?->academic_year)->toBe('2026/2027')
        ->and($activePeriod?->semester)->toBe('genap')
        ->and($activePeriod?->default_weight_nh)->toBe(60);
});

it('mengelola kelompok mapel, mata pelajaran, rombel, wali kelas, pengampu, dan cetak', function () {
    $this->seed();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();

    $this->actingAs($proktor)
        ->post(route('academic.subject-groups.store'), [
            'name' => 'Kelompok Muatan Contoh',
            'sort_order' => 5,
        ])
        ->assertRedirect(route('academic.subjects', ['tab' => 'kelompok']));

    $newGroup = SubjectGroup::query()->where('name', 'Kelompok Muatan Contoh')->firstOrFail();

    $this->actingAs($proktor)
        ->put(route('academic.subject-groups.update', $newGroup), [
            'name' => 'Kelompok Lokal Contoh',
            'sort_order' => 6,
        ])
        ->assertRedirect(route('academic.subjects', ['tab' => 'kelompok']));

    expect($newGroup->fresh()->name)->toBe('Kelompok Lokal Contoh');

    $usedGroup = SubjectGroup::query()->whereHas('subjects')->firstOrFail();
    $this->actingAs($proktor)
        ->delete(route('academic.subject-groups.destroy', $usedGroup))
        ->assertSessionHasErrors('group');

    $this->actingAs($proktor)
        ->post(route('academic.subjects.store'), [
            'subject_group_id' => $newGroup->id,
            'code' => 'MLK',
            'name' => 'Muatan Lokal Contoh',
            'grade_levels' => ['VII'],
            'kkm_by_level' => ['VII' => 76],
        ])
        ->assertRedirect(route('academic.subjects'));

    $newSubject = Subject::query()->where('code', 'MLK')->firstOrFail();

    $teacher = User::factory()->create(['is_active' => true]);
    $this->actingAs($proktor)
        ->post(route('academic.classrooms.store'), [
            'grade_level' => 'VII',
            'name' => 'VII B',
            'homeroom_teacher_id' => $teacher->id,
        ])
        ->assertRedirect(route('academic.classrooms'));

    $newClassroom = Classroom::query()->where('name', 'VII B')->firstOrFail();
    expect($teacher->fresh()->roles->pluck('slug'))->toContain('wali_kelas');

    $this->actingAs($proktor)
        ->put(route('academic.assignments.update'), [
            'classroom_id' => $newClassroom->id,
            'teachers' => [
                $newSubject->id => $teacher->id,
            ],
        ])
        ->assertRedirect(route('academic.assignments', ['kelas' => $newClassroom->id]));

    expect(TeachingAssignment::query()
        ->where('classroom_id', $newClassroom->id)
        ->where('subject_id', $newSubject->id)
        ->value('teacher_id'))->toBe($teacher->id);
    expect($teacher->fresh()->roles->pluck('slug'))->toContain('guru_mapel');

    $this->actingAs($proktor)
        ->put(route('report-cards.settings.update'), [
            'report_place' => 'Cirengit Contoh',
            'report_date' => '2025-12-22',
            'top_rank_limit' => 3,
            'watermark_text' => 'RAHASIA CONTOH',
            'show_watermark' => '1',
        ])
        ->assertRedirect(route('report-cards.settings'));

    expect(AcademicPeriod::active()?->top_rank_limit)->toBe(3)
        ->and(AcademicPeriod::active()?->show_watermark)->toBeTrue();

    // Uji hapus kelompok setelah mapel dipindah tidak dilakukan, pastikan kelompok kosong terhapus
    $unusedGroup = SubjectGroup::query()->create(['name' => 'Kelompok Kosong Sementara', 'sort_order' => 9]);
    $this->actingAs($proktor)
        ->delete(route('academic.subject-groups.destroy', $unusedGroup))
        ->assertRedirect(route('academic.subjects', ['tab' => 'kelompok']));
    expect(SubjectGroup::query()->find($unusedGroup->id))->toBeNull();
});
