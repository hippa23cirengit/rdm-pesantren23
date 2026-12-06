<?php

use App\Models\User;
use App\Modules\Academic\Actions\StoreMasterAcademicYearAction;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\SchoolProfile;
use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\AccessControl\Models\Role;
use App\Modules\Homeroom\Models\Extracurricular;
use App\Modules\Homeroom\Models\StudentExtracurricular;
use App\Modules\Students\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('merender halaman sumatif tanpa ketergantungan atribut Alpine atau x-cloak dan punya action form bawaan server', function () {
    $this->seed();

    $guru = User::query()->where('email', 'guru@contoh.test')->firstOrFail();
    $assignment = TeachingAssignment::query()->where('teacher_id', $guru->id)->firstOrFail();
    $storeUrl = route('grading.sumatif.assessments.store', $assignment);

    $response = $this->actingAs($guru)
        ->get(route('grading.sumatif', ['mapel' => $assignment->subject->code, 'kelas' => $assignment->classroom->name]))
        ->assertOk();

    $mainHtml = str($response->getContent())->after('<main')->before('</main>')->toString();

    expect($mainHtml)->not->toContain('x-data')
        ->and($mainHtml)->not->toContain('x-cloak')
        ->and($mainHtml)->not->toContain('x-on:')
        ->and($mainHtml)->not->toContain('x-bind:')
        ->and($mainHtml)->not->toContain('x-model')
        ->and($mainHtml)->not->toContain('x-show')
        ->and($mainHtml)->toContain('data-sumatif-open-create')
        ->and($mainHtml)->toContain('data-sumatif-form')
        ->and($mainHtml)->toContain('action="'.$storeUrl.'"');
});

it('mengizinkan guru mapel murni yang ditunjuk sebagai pembina ekstrakurikuler mengakses menu dan menyimpan nilai tanpa 403', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $guruRole = Role::query()->where('slug', 'guru_mapel')->firstOrFail();

    $guruBiasa = User::factory()->create([
        'name' => 'Ustadz Pembina Baru',
        'email' => 'pembina.ekskul@contoh.test',
        'is_active' => true,
    ]);
    $guruBiasa->roles()->sync([$guruRole->id]);

    // 1. Admin menetapkan guruBiasa sebagai pembina ekstrakurikuler baru
    $this->actingAs($proktor)
        ->post(route('homeroom.extracurriculars.store'), [
            'name' => 'Hadroh Madrasah',
            'coordinator_id' => $guruBiasa->id,
            'schedule' => 'Kamis, 15.00 WIB',
        ])
        ->assertRedirect(route('homeroom.extracurriculars'));

    $hadroh = Extracurricular::query()->where('name', 'Hadroh Madrasah')->firstOrFail();
    $freshGuru = $guruBiasa->fresh();

    expect(Role::query()->where('slug', 'pembina_ekskul')->exists())->toBeTrue()
        ->and($freshGuru->can('homeroom.extracurricular.manage'))->toBeTrue();

    // Dashboard & menu tugas tambahan ekskul dapat diakses tanpa 403
    $this->actingAs($freshGuru)
        ->get(route('homeroom.extracurricular-duty', ['ekskul' => $hadroh->id]))
        ->assertOk()
        ->assertSee('Hadroh Madrasah');

    $student = Student::query()->where('status', 'active')->firstOrFail();
    $this->actingAs($freshGuru)
        ->post(route('homeroom.extracurricular-duty.enroll', $hadroh), [
            'student_id' => $student->id,
        ])
        ->assertRedirect(route('homeroom.extracurricular-duty', ['ekskul' => $hadroh->id]));

    $record = StudentExtracurricular::query()
        ->where('extracurricular_id', $hadroh->id)
        ->where('student_id', $student->id)
        ->firstOrFail();

    $this->actingAs($freshGuru)
        ->put(route('homeroom.extracurricular-duty.save', $hadroh), [
            'records' => [
                $record->id => ['score' => 90, 'predicate' => 'Sangat Baik', 'note' => 'Aktif latihan'],
            ],
        ])
        ->assertRedirect(route('homeroom.extracurricular-duty', ['ekskul' => $hadroh->id]));

    // 2. Uji data existing tanpa role pembina_ekskul terpasang manual di role_user tetap tidak 403
    $pembinaRole = Role::query()->where('slug', 'pembina_ekskul')->firstOrFail();
    $freshGuru->roles()->detach($pembinaRole->id);
    $freshGuru->flushPermissionCache();

    $this->actingAs($freshGuru->fresh())
        ->get(route('homeroom.extracurricular-duty', ['ekskul' => $hadroh->id]))
        ->assertOk();
});

it('mengisi otomatis tempat cetak dan alamat pada kertas rapor PDF dari alamat profil lembaga', function () {
    $this->seed();

    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $school = SchoolProfile::current();
    $student = Student::query()->where('nis', '2025001')->firstOrFail();

    $school->update([
        'address' => 'Jl. Raya Cianjur No. 12, Cianjur',
        'print_kop_mode' => 'custom',
        'print_kop_line3' => null,
        'print_cover_regency' => null,
    ]);

    // Periode lama masih menyimpan default migrasi "Kabupaten Bandung"
    $activePeriod = AcademicPeriod::active();
    $activePeriod->update(['report_place' => 'Kabupaten Bandung']);

    $this->actingAs($proktor)
        ->get(route('report-cards.print.student', $student))
        ->assertOk()
        ->assertSee('Jl. Raya Cianjur No. 12, Cianjur')
        ->assertSee('Cianjur,')
        ->assertDontSee('Kabupaten Bandung,');

    // Membuat Tahun Pelajaran baru saat belum ada periode aktif mengambil tempat cetak dari alamat lembaga
    AcademicPeriod::query()->update(['is_active' => false]);
    $newPeriod = app(StoreMasterAcademicYearAction::class)->execute([
        'academic_year' => '2026/2027',
        'semester' => 'ganjil',
    ]);

    expect($newPeriod->report_place)->toBe('Cianjur');
});
