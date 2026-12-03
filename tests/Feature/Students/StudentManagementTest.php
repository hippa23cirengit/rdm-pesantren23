<?php

use App\Models\User;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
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

    // 4. Kenaikan massal VII B -> VIII A
    $this->actingAs($proktor)
        ->post(route('students.promotions.store'), [
            'source_classroom_id' => $c7b->id,
            'target_destination' => (string) $c8a->id,
            'student_ids' => [$student->id],
        ])
        ->assertRedirect(route('students.promotions', ['asal' => $c7b->id]));

    expect(StudentEnrollment::query()
        ->where('academic_period_id', $period->id)
        ->where('student_id', $student->id)
        ->value('classroom_id'))->toBe($c8a->id);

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
