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

    // Wali kelas menyimpan absensi (SIA) saja tanpa kolom kepribadian
    $this->actingAs($guruWalas)
        ->put(route('homeroom.attendance.save'), [
            'classroom_id' => $c7a->id,
            'attendances' => [
                $s1->id => ['sick' => 2, 'permission' => 1, 'absent' => 0],
            ],
        ])
        ->assertRedirect(route('homeroom.attendance', ['kelas' => $c7a->id]));

    expect(StudentAttendance::query()->where('student_id', $s1->id)->value('sick'))->toBe(2)
        ->and(StudentAttendance::query()->where('student_id', $s1->id)->value('permission'))->toBe(1)
        ->and(StudentAttendance::query()->where('student_id', $s1->id)->value('absent'))->toBe(0);

    // Tetap dukung payload kepribadian bila disimpan secara terprogram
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

    // Wali kelas menyimpan catatan wali kelas (cukup field notes tanpa status kenaikan)
    $this->actingAs($guruWalas)
        ->put(route('homeroom.notes.save'), [
            'classroom_id' => $c7a->id,
            'notes' => [$s1->id => 'Pertahankan prestasi dan akhlaq mulia.'],
        ])
        ->assertRedirect();

    expect(StudentHomeroomNote::query()->where('student_id', $s1->id)->value('note'))
        ->toBe('Pertahankan prestasi dan akhlaq mulia.');

    SchoolProfile::query()->firstOrFail()->update(['mudir_nip' => '197501012005011001']);

    // Halaman Cetak Rapor Siswa mendukung filter tingkat, kelas, pencarian, dan seluruh tombol cetak RDM
    $this->actingAs($proktor)
        ->get(route('report-cards.index', ['tingkat' => 'VII', 'kelas' => $c7a->id, 'q' => 'Ahmad']))
        ->assertOk()
        ->assertSee('Cetak Rapor Siswa')
        ->assertSee('belum dikirim/dikunci')
        ->assertSee('Semua Rapor')
        ->assertSee('Semua Nilai')
        ->assertSee('Legger PDF')
        ->assertSee('Legger Excel')
        ->assertSee('Ahmad Fulan')
        ->assertSee(route('report-cards.print.recap', $s1))
        ->assertDontSee(route('report-cards.print.recap', $s3));

    // Proktor & Wali Kelas dapat melihat leger, cetak F4, dan ekspor Excel
    $this->actingAs($guruWalas)->get(route('report-cards.print.student', $s1))
        ->assertOk()
        ->assertSee('Times New Roman')
        ->assertSee('CAPAIAN HASIL BELAJAR')
        ->assertSee('Capaian Kompetensi')
        ->assertSee('Tanggapan Orang Tua/Wali')
        ->assertSee('AHMAD FULAN')
        ->assertSee('NIP. 197501012005011001');
    $this->actingAs($guruWalas)->get(route('report-cards.print.scores', $c7a))
        ->assertOk()
        ->assertSee('Times New Roman')
        ->assertSee('CAPAIAN HASIL BELAJAR')
        ->assertSee('Nilai Akhir')
        ->assertSee('AHMAD FULAN');
    $this->actingAs($guruWalas)->get(route('report-cards.print.scores', ['classroom' => $c7a, 'santri' => $s1->id]))
        ->assertOk()
        ->assertSee('Cetak Lembar Nilai Rapor F4 (1 santri)');
    $this->actingAs($guruWalas)->get(route('report-cards.print.recap', $s1))
        ->assertOk()
        ->assertSee('Times New Roman')
        ->assertSee('REKAP HASIL BELAJAR')
        ->assertSee('AHMAD FULAN')
        ->assertSee('86');
    $this->actingAs($guruWalas)->get(route('report-cards.print.attachment', $s1))
        ->assertOk()
        ->assertSee('Times New Roman')
        ->assertSee('PETUNJUK PENGISIAN')
        ->assertSee('KETERANGAN PINDAH MADRASAH')
        ->assertSee('AHMAD FULAN');
    $this->actingAs($guruWalas)->get(route('report-cards.print.batch', $c7a))
        ->assertOk()
        ->assertSee('Cetak Rapor Siswa F4');
    $this->actingAs($guruWalas)->get(route('report-cards.print.covers', $c7a))
        ->assertOk()
        ->assertSee('Times New Roman')
        ->assertSee('LAPORAN HASIL BELAJAR')
        ->assertSee('MADRASAH TSANAWIYAH')
        ->assertSee('(MTs)')
        ->assertSee('NIS MADRASAH')
        ->assertDontSee('Logo PPI 23.png')
        ->assertDontSee('kemenag', false);
    $this->actingAs($guruWalas)->get(route('report-cards.print.biodata', $c7a))
        ->assertOk()
        ->assertSee('Times New Roman')
        ->assertSee('IDENTITAS PESERTA DIDIK')
        ->assertSee('Foto')
        ->assertSee('NIP. 197501012005011001');
    $this->actingAs($proktor)->get(route('report-cards.print.ledger', $c7a))
        ->assertOk()
        ->assertSee('Times New Roman')
        ->assertSee('LEGGER KELAS')
        ->assertSee('LEGER NILAI RAPOR')
        ->assertSee('Rata-rata Kelas')
        ->assertSee('NIP. 197501012005011001');

    $xlsxResponse = $this->actingAs($proktor)->get(route('report-cards.export.ledger', $c7a));
    $xlsxResponse->assertOk();
    expect($xlsxResponse->headers->get('content-disposition'))->toContain('Leger-VII-A.xlsx');
});
