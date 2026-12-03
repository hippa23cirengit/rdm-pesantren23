<?php

use App\Models\User;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\SchoolProfile;
use App\Modules\Homeroom\Models\Extracurricular;
use App\Modules\Homeroom\Models\StudentAchievement;
use App\Modules\Homeroom\Models\StudentAttendance;
use App\Modules\Homeroom\Models\StudentExtracurricular;
use App\Modules\Homeroom\Models\StudentHomeroomNote;
use App\Modules\Homeroom\Models\StudentPersonality;
use App\Modules\Students\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('menyimpan data pembina ekstrakurikuler dan wali kelas serta mencetak rapor PDF dan leger CSV', function () {
    $this->seed();

    $guruWalas = User::query()->where('email', 'guru@contoh.test')->firstOrFail();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $c7a = Classroom::query()->where('name', 'VII A')->firstOrFail();
    $pramuka = Extracurricular::query()->where('name', 'Pramuka')->firstOrFail();
    $s1 = Student::query()->where('nis', '2025001')->firstOrFail();
    $s3 = Student::query()->where('nis', '2025003')->firstOrFail();

    // Pembina mendaftarkan Zaid ke Pramuka lalu menyimpan nilai ekskul
    $this->actingAs($guruWalas)
        ->post(route('homeroom.extracurricular-duty.enroll', $pramuka), [
            'student_id' => $s3->id,
        ])
        ->assertRedirect();

    $record = StudentExtracurricular::query()
        ->where('extracurricular_id', $pramuka->id)
        ->where('student_id', $s3->id)
        ->firstOrFail();

    $this->actingAs($guruWalas)
        ->put(route('homeroom.extracurricular-duty.save', $pramuka), [
            'records' => [
                $record->id => [
                    'score' => 92,
                    'predicate' => 'Sangat Baik',
                    'note' => 'Aktif dalam kegiatan baris-berbaris',
                ],
            ],
        ])
        ->assertRedirect();

    expect($record->fresh()->score)->toBe(92);

    // Wali kelas menyimpan absensi & 6 aspek kepribadian
    $this->actingAs($guruWalas)
        ->put(route('homeroom.attendance.save'), [
            'classroom_id' => $c7a->id,
            'attendances' => [
                $s1->id => ['sick' => 2, 'permission' => 1, 'absent' => 0],
            ],
            'personalities' => [
                $s1->id => [
                    'ibadah' => 91,
                    'akhlaq' => 90,
                    'kerajinan' => 89,
                    'kedisiplinan' => 90,
                    'kerapihan' => 88,
                    'kebersihan' => 92,
                ],
            ],
        ])
        ->assertRedirect(route('homeroom.attendance', ['kelas' => $c7a->id]));

    expect(StudentAttendance::query()->where('student_id', $s1->id)->value('sick'))->toBe(2)
        ->and(StudentPersonality::query()->where('student_id', $s1->id)->value('ibadah'))->toBe(91);

    // Wali kelas menambah dan menghapus prestasi
    $this->actingAs($guruWalas)
        ->post(route('homeroom.achievements.store'), [
            'classroom_id' => $c7a->id,
            'student_id' => $s1->id,
            'type' => 'Non-Akademik',
            'title' => 'Juara 1 Kaligrafi Contoh',
            'year' => '2025',
        ])
        ->assertRedirect();

    $achievement = StudentAchievement::query()->where('title', 'Juara 1 Kaligrafi Contoh')->firstOrFail();
    $this->actingAs($guruWalas)
        ->delete(route('homeroom.achievements.destroy', $achievement))
        ->assertRedirect();
    expect(StudentAchievement::query()->find($achievement->id))->toBeNull();

    // Wali kelas menyimpan catatan & keputusan kenaikan
    $this->actingAs($guruWalas)
        ->put(route('homeroom.notes.save'), [
            'classroom_id' => $c7a->id,
            'notes' => [$s1->id => 'Pertahankan prestasi dan akhlaq mulia.'],
            'promotion_statuses' => [$s1->id => 'promoted'],
        ])
        ->assertRedirect();

    expect(StudentHomeroomNote::query()->where('student_id', $s1->id)->value('note'))
        ->toBe('Pertahankan prestasi dan akhlaq mulia.');

    SchoolProfile::query()->firstOrFail()->update(['mudir_nip' => '197501012005011001']);

    // Proktor & Wali Kelas dapat melihat leger, cetak A4, dan ekspor CSV
    $this->actingAs($guruWalas)->get(route('report-cards.print.student', $s1))
        ->assertOk()
        ->assertSee('LAPORAN HASIL BELAJAR SANTRI')
        ->assertSee('Ahmad Fulan')
        ->assertSee('NIP. 197501012005011001');
    $this->actingAs($guruWalas)->get(route('report-cards.print.batch', $c7a))
        ->assertOk()
        ->assertSee('Pratinjau Cetak Rapor A4');
    $this->actingAs($guruWalas)->get(route('report-cards.print.covers', $c7a))
        ->assertOk()
        ->assertSee('RAPOR PESERTA DIDIK');
    $this->actingAs($guruWalas)->get(route('report-cards.print.biodata', $c7a))
        ->assertOk()
        ->assertSee('IDENTITAS PESERTA DIDIK')
        ->assertSee('NIP. 197501012005011001');
    $this->actingAs($proktor)->get(route('report-cards.print.ledger', $c7a))
        ->assertOk()
        ->assertSee('LEGER NILAI RAPOR');

    $xlsxResponse = $this->actingAs($proktor)->get(route('report-cards.export.ledger', $c7a));
    $xlsxResponse->assertOk();
    expect($xlsxResponse->headers->get('content-disposition'))->toContain('Leger-VII-A.xlsx');
});
