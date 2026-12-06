<?php

use App\Models\User;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\Subject;
use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\AccessControl\Actions\RecordActivityAction;
use App\Modules\AccessControl\Actions\ResolveWorkspaceModeAction;
use App\Modules\AccessControl\Models\Permission;
use App\Modules\AccessControl\Models\Role;
use App\Modules\Homeroom\Models\Extracurricular;
use App\Modules\Students\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('menjaga modal tambah pengguna agar tidak memakai class modal-open permanen saat gagal validasi', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();

    $response = $this->actingAs($proktor)
        ->from(route('users.index'))
        ->followingRedirects()
        ->post(route('users.store'), [
            '_form' => 'create',
            'name' => 'Guru Duplikat',
            'email' => $proktor->email,
        ]);

    $response->assertOk();
    expect($response->getContent())
        ->not->toContain('class="modal modal-open"')
        ->and($response->getContent())->toContain("getElementById('modal-tambah-pengguna')?.showModal()");
});

it('menempatkan tombol default simpan nilai lebih awal pada form PAS/SAS dan menjaga route aktif di switcher mapel', function () {
    $this->seed();

    $guru = User::query()->where('email', 'guru@contoh.test')->firstOrFail();
    $assignment = TeachingAssignment::query()->where('teacher_id', $guru->id)->firstOrFail();

    $secondSubject = Subject::query()->create([
        'curriculum_id' => $assignment->classroom->curriculum_id,
        'subject_group_id' => $assignment->subject->subject_group_id,
        'code' => 'E2ETEST01',
        'name' => 'Uji Switcher Mapel',
    ]);
    TeachingAssignment::query()->create([
        'academic_period_id' => $assignment->academic_period_id,
        'classroom_id' => $assignment->classroom_id,
        'subject_id' => $secondSubject->id,
        'teacher_id' => $guru->id,
        'weight_nh' => 50,
        'weight_pts' => 20,
        'weight_pas' => 30,
        'weekly_hours' => 2,
    ]);

    $response = $this->actingAs($guru)
        ->get(route('grading.sas', [
            'mapel' => $assignment->subject->code,
            'kelas' => $assignment->classroom->name,
        ]))
        ->assertOk();

    $html = $response->getContent();
    $savePos = strpos($html, 'value="save"');
    $bulkPos = strpos($html, 'value="bulk"');

    expect($savePos)->not->toBeFalse()
        ->and($bulkPos)->not->toBeFalse()
        ->and($savePos)->toBeLessThan($bulkPos)
        ->and($html)->toContain('action="'.route('grading.sas').'"');
});

it('menolak wali kelas mengakses edit biodata santri yang tidak terdaftar di rombel aktif binaannya', function () {
    $this->seed();

    $classroom = Classroom::query()->whereNotNull('homeroom_teacher_id')->firstOrFail();
    $walas = $classroom->homeroomTeacher;
    expect($walas)->not->toBeNull();

    $unenrolledStudent = Student::query()->create([
        'name' => 'Santri Tanpa Kelas',
        'nisn' => '9988776655',
        'gender' => 'L',
        'status' => 'active',
    ]);

    $this->actingAs($walas)
        ->get(route('homeroom.students.edit', $unenrolledStudent))
        ->assertForbidden();

    $this->actingAs($walas)
        ->put(route('homeroom.students.update', $unenrolledStudent), [
            'nisn' => $unenrolledStudent->nisn,
            'name' => 'Ubah Ilegal',
            'gender' => 'L',
        ])
        ->assertForbidden();
});

it('membuka accordion sidebar Lembaga pada halaman edit mapel dan menyembunyikan tombol PDF jika tidak punya izin export pdf', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $subject = Subject::query()->firstOrFail();

    $editSubjectHtml = $this->actingAs($proktor)
        ->get(route('academic.subjects.edit', $subject))
        ->assertOk()
        ->getContent();

    expect($editSubjectHtml)->toContain('<span>Lembaga</span>')
        ->and($editSubjectHtml)->toContain('open');

    $ledgerOnlyRole = Role::query()->create([
        'slug' => 'peninjau_leger',
        'name' => 'Peninjau Leger Saja',
        'description' => 'Hanya melihat leger tanpa ekspor PDF',
    ]);
    $ledgerPermId = Permission::query()
        ->where('slug', 'report_cards.ledger.view')
        ->value('id');
    $ledgerOnlyRole->permissions()->sync([$ledgerPermId]);

    $viewer = User::factory()->create(['is_active' => true]);
    $viewer->roles()->sync([$ledgerOnlyRole->id]);

    $reportHtml = $this->actingAs($viewer)
        ->get(route('report-cards.index'))
        ->assertOk()
        ->getContent();

    expect($reportHtml)->toContain('Legger Excel')
        ->and($reportHtml)->not->toContain('Semua Rapor');
});

it('mengaktifkan mode guru di sidebar untuk pembina ekstrakurikuler murni tanpa mengaktifkan Mode Guru bagi proktor tanpa ekskul', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $pembinaRole = Role::query()->where('slug', 'pembina_ekskul')->firstOrFail();

    $pembina = User::factory()->create([
        'name' => 'Pembina Ekskul Murni',
        'email' => 'murni.ekskul@contoh.test',
        'is_active' => true,
    ]);
    $pembina->roles()->sync([$pembinaRole->id]);

    Extracurricular::query()->create([
        'name' => 'Panahan E2E',
        'coordinator_id' => $pembina->id,
        'schedule' => 'Sabtu',
    ]);

    $resolver = app(ResolveWorkspaceModeAction::class);

    expect($resolver->execute($proktor))
        ->toMatchArray(['mode' => 'admin', 'canSwitch' => false])
        ->and($resolver->execute($pembina))
        ->toMatchArray(['mode' => 'guru', 'canGuru' => true, 'canSwitch' => false]);

    $sidebarHtml = $this->actingAs($pembina)
        ->get(route('dashboard'))
        ->assertOk()
        ->getContent();

    expect($sidebarHtml)->toContain('Tugas Tambahan')
        ->and($sidebarHtml)->toContain('Panahan E2E');
});

it('membatasi panjang kolom log aktivitas agar multi-peran tidak melebihi batas varchar MariaDB', function () {
    $log = app(RecordActivityAction::class)->execute(
        null,
        str_repeat('Nama Panjang ', 20),
        'Admin RDM, Guru Mata Pelajaran, Wali Kelas, Pembina Ekstrakurikuler',
        str_repeat('Deskripsi Panjang ', 25),
        str_repeat('StatusPanjang', 3),
    );

    expect(mb_strlen($log->actor_label))->toBeLessThanOrEqual(150)
        ->and(mb_strlen($log->level))->toBeLessThanOrEqual(40)
        ->and(mb_strlen($log->description))->toBeLessThanOrEqual(255)
        ->and(mb_strlen($log->status))->toBeLessThanOrEqual(20);
});

it('menampilkan menu monitoring pimpinan pada sidebar ketika mudir merangkap guru mapel, ekskul, atau wali kelas', function () {
    $this->seed();

    $mudirRole = Role::query()->where('slug', 'mudir')->firstOrFail();
    $guruRole = Role::query()->where('slug', 'guru_mapel')->firstOrFail();

    $mudirGuru = User::factory()->create();
    $mudirGuru->roles()->sync([$mudirRole->id, $guruRole->id]);

    $resolver = app(ResolveWorkspaceModeAction::class);
    expect($resolver->execute($mudirGuru))
        ->toMatchArray(['mode' => 'guru', 'canGuru' => true, 'canSwitch' => false]);

    $dashboardHtml = $this->actingAs($mudirGuru)
        ->get(route('dashboard'))
        ->assertOk()
        ->getContent();

    expect($dashboardHtml)
        ->toContain('Monitoring Pimpinan')
        ->toContain(route('grading.status'))
        ->toContain(route('report-cards.index'))
        ->toContain(route('report-cards.archive'));
});
