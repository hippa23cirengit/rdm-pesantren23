<?php

use App\Models\User;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\Subject;
use App\Modules\Academic\Models\SubjectGroup;
use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Models\FinalGrade;
use App\Modules\Students\Models\Student;
use App\Shared\Support\XlsxWorkbook;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function makeUploadedXlsx(array $headers, array $rows, string $name = 'import.xlsx', bool $failRealPath = false): UploadedFile
{
    $binary = XlsxWorkbook::buildBinary(
        title: 'TEST IMPORT RDM',
        subtitle: 'Baris uji otomatis',
        headers: $headers,
        rows: $rows,
        emptyBorderedRows: 2,
    );

    $tmpPath = tempnam(sys_get_temp_dir(), 'upl_xlsx_').'.xlsx';
    file_put_contents($tmpPath, $binary);

    if ($failRealPath) {
        return new class($tmpPath, $name, 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true) extends UploadedFile
        {
            public function getRealPath(): string|false
            {
                return false;
            }
        };
    }

    return new UploadedFile(
        $tmpPath,
        $name,
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        null,
        true,
    );
}

it('mengunduh template bergaris dan mengimpor guru, mapel, dan santri via Excel xlsx', function () {
    $this->seed();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $c7a = Classroom::query()->where('name', 'VII A')->firstOrFail();

    // 1. Download templates
    $this->actingAs($proktor)->get(route('users.template'))->assertOk();
    $this->actingAs($proktor)->get(route('academic.subjects.template'))->assertOk();
    $this->actingAs($proktor)->get(route('students.template', ['rombel' => $c7a->id]))->assertOk();

    // 2. Import Guru/Staf via Excel -> otomatis mendapat sandi bawaan 123456@MTspersis23
    $usersUpload = makeUploadedXlsx(
        ['Nama Lengkap *', 'Alamat Email *', 'NUPTK', 'NIK', 'Status Aktif (YA/TIDAK)'],
        [
            ['Ustadz Impor Fulan', 'impor.guru@contoh.test', '9111222233334444', '3211222233334444', 'YA'],
        ],
        'guru.xlsx',
    );

    $this->actingAs($proktor)
        ->post(route('users.import'), ['excel_file' => $usersUpload])
        ->assertRedirect(route('users.index'))
        ->assertSessionHas('status');

    $importedUser = User::query()->where('email', 'impor.guru@contoh.test')->firstOrFail();
    expect($importedUser->nuptk)->toBe('9111222233334444')
        ->and($importedUser->is_active)->toBeTrue()
        ->and(Hash::check(User::DEFAULT_PASSWORD, $importedUser->password))->toBeTrue();

    // 3. Import Mata Pelajaran via Excel (membuat kelompok baru otomatis)
    $subjectsUpload = makeUploadedXlsx(
        ['Kode Mapel *', 'Nama Mata Pelajaran *', 'Kelompok Mapel *', 'Tingkat * (VII/VIII/IX)', 'KKM * (0-100)'],
        [
            ['KLF-7', 'Kaligrafi Arab', 'Seni Pesantren', 'VII', 77],
        ],
        'mapel.xlsx',
    );

    $this->actingAs($proktor)
        ->post(route('academic.subjects.import'), ['excel_file' => $subjectsUpload])
        ->assertRedirect(route('academic.subjects'))
        ->assertSessionHas('status');

    $importedSubject = Subject::query()->where('code', 'KLF-7')->with('gradeLevels')->firstOrFail();
    expect($importedSubject->kkmForGrade('VII'))->toBe(77)
        ->and(SubjectGroup::query()->where('name', 'Seni Pesantren')->exists())->toBeTrue();

    // 4. Import Data Lengkap Santri via Excel
    $studentsUpload = makeUploadedXlsx(
        [
            'NIS *', 'NISN', 'Nama Lengkap Santri *', 'L/P *', 'Rombel *', 'Tempat Lahir',
            'Tanggal Lahir', 'Agama', 'Status Keluarga', 'Anak Ke', 'Telpon Santri', 'Alamat Santri',
            'Sekolah Asal', 'Tanggal Diterima', 'Terima di Kelas', 'Nama Ayah', 'Pekerjaan Ayah',
            'Nama Ibu', 'Pekerjaan Ibu', 'Alamat Orang Tua', 'Nama Wali', 'Pekerjaan Wali', 'Alamat Wali',
        ],
        [
            [
                '2026888', '0128888888', 'Santri Impor Contoh', 'P', 'VII A', 'Garut',
                '14/02/2014', 'Islam', 'Anak Kandung', '2', '081234567890', 'Jl. Impor Contoh',
                'SDN Contoh Imp', '2025-07-15', 'VII', 'Ayah Imp', 'Wiraswasta / Pedagang',
                'Ibu Imp', 'Ibu Rumah Tangga', 'Jl. Ortu Imp', '', '', '',
            ],
        ],
        'santri.xlsx',
    );

    $this->actingAs($proktor)
        ->post(route('students.import'), ['excel_file' => $studentsUpload])
        ->assertRedirect(route('students.index'))
        ->assertSessionHas('status');

    $importedStudent = Student::query()->where('nis', '2026888')->firstOrFail();
    expect($importedStudent->name)->toBe('Santri Impor Contoh')
        ->and($importedStudent->gender)->toBe('P')
        ->and($importedStudent->birth_date?->format('Y-m-d'))->toBe('2014-02-14')
        ->and($importedStudent->family_status)->toBe('Anak Kandung')
        ->and($importedStudent->birth_order)->toBe(2)
        ->and($importedStudent->father_job)->toBe('Wiraswasta / Pedagang');
});

it('mengekspor template dan mengimpor nilai sumatif serta PAS/SAS via Excel lalu menghitung HPA otomatis', function () {
    $this->seed();
    $guru = User::query()->where('email', 'guru@contoh.test')->firstOrFail();
    $c7a = Classroom::query()->where('name', 'VII A')->firstOrFail();
    $fqh = Subject::query()->where('code', 'FQH')->firstOrFail();
    $assignment = TeachingAssignment::query()
        ->where('classroom_id', $c7a->id)
        ->where('subject_id', $fqh->id)
        ->firstOrFail();

    $this->actingAs($guru)->get(route('grading.sumatif.export', $assignment))->assertOk();
    $this->actingAs($guru)->get(route('grading.sas.export', $assignment))->assertOk();

    // Import Sumatif: ubah nilai Sumatif 1..3 untuk NIS 2025001 (Ahmad Fulan) menjadi 90, 92, 94 (RPH = 92)
    $sumatifUpload = makeUploadedXlsx(
        ['NIS *', 'NISN', 'Nama Santri', 'L/P', 'Sumatif 1', 'Sumatif 2', 'Sumatif 3'],
        [
            ['2025001', '0120000001', 'Ahmad Fulan', 'L', 90, 92, 94],
        ],
        'sumatif.xlsx',
    );

    $this->actingAs($guru)
        ->post(route('grading.sumatif.import', $assignment), ['excel_file' => $sumatifUpload])
        ->assertRedirect(route('grading.sumatif', ['mapel' => 'FQH', 'kelas' => 'VII A']))
        ->assertSessionHas('status');

    // Import PAS/SAS: isi nilai PAS = 96 untuk NIS 2025001. Bobot 3:1 -> HPA = round((92*3 + 96*1)/4) = 93 (A)
    $sasUpload = makeUploadedXlsx(
        ['NIS *', 'NISN', 'Nama Santri', 'L/P', 'Nilai PTS', 'Nilai PAS / SAS'],
        [
            ['2025001', '0120000001', 'Ahmad Fulan', 'L', '', 96],
        ],
        'sas.xlsx',
    );

    $this->actingAs($guru)
        ->post(route('grading.sas.import', $assignment), ['excel_file' => $sasUpload])
        ->assertRedirect(route('grading.sas', ['mapel' => 'FQH', 'kelas' => 'VII A']))
        ->assertSessionHas('status');

    $s1 = Student::query()->where('nis', '2025001')->firstOrFail();
    $final = FinalGrade::query()
        ->where('teaching_assignment_id', $assignment->id)
        ->where('student_id', $s1->id)
        ->firstOrFail();

    expect($final->rph)->toBe(92)
        ->and($final->pas)->toBe(96)
        ->and($final->hpa)->toBe(93)
        ->and($final->predicate)->toBe('A')
        ->and($final->is_passed)->toBeTrue();
});

it('tetap memproses seluruh impor Excel saat getRealPath mengembalikan false seperti di Windows Temp', function () {
    $this->seed();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $guru = User::query()->where('email', 'guru@contoh.test')->firstOrFail();
    $c7a = Classroom::query()->where('name', 'VII A')->firstOrFail();
    $fqh = Subject::query()->where('code', 'FQH')->firstOrFail();
    $assignment = TeachingAssignment::query()
        ->where('classroom_id', $c7a->id)
        ->where('subject_id', $fqh->id)
        ->firstOrFail();

    $subjectsUpload = makeUploadedXlsx(
        ['Kode Mapel *', 'Nama Mata Pelajaran *', 'Kelompok Mapel *', 'Tingkat * (VII/VIII/IX)', 'KKM * (0-100)'],
        [['WIN-7', 'Uji Windows Temp', 'Umum', 'VII', 76]],
        'mapel-win.xlsx',
        failRealPath: true,
    );

    $this->actingAs($proktor)
        ->post(route('academic.subjects.import'), ['excel_file' => $subjectsUpload])
        ->assertRedirect(route('academic.subjects'))
        ->assertSessionHas('status');

    expect(Subject::query()->where('code', 'WIN-7')->exists())->toBeTrue();

    $usersUpload = makeUploadedXlsx(
        ['Nama Lengkap *', 'Alamat Email *', 'NUPTK', 'NIK', 'Status Aktif (YA/TIDAK)'],
        [['Ustadz Temp Win', 'temp.win@contoh.test', '', '', 'YA']],
        'guru-win.xlsx',
        failRealPath: true,
    );

    $this->actingAs($proktor)
        ->post(route('users.import'), ['excel_file' => $usersUpload])
        ->assertRedirect(route('users.index'))
        ->assertSessionHas('status');

    expect(User::query()->where('email', 'temp.win@contoh.test')->exists())->toBeTrue();

    $studentsUpload = makeUploadedXlsx(
        ['NIS', 'NISN *', 'Nama Lengkap Santri *', 'L/P *', 'Rombel *'],
        [['', '0126999001', 'Santri Temp Win', 'L', 'VII A']],
        'santri-win.xlsx',
        failRealPath: true,
    );

    $this->actingAs($proktor)
        ->post(route('students.import'), ['excel_file' => $studentsUpload])
        ->assertRedirect(route('students.index'))
        ->assertSessionHas('status');

    $tempStudent = Student::query()->where('nisn', '0126999001')->firstOrFail();
    expect($tempStudent->nis)->toBeNull();

    // Impor santri tanpa NISN ditolak
    $missingNisnUpload = makeUploadedXlsx(
        ['NIS', 'NISN *', 'Nama Lengkap Santri *', 'L/P *', 'Rombel *'],
        [['2026998', '', 'Santri Tanpa NISN Excel', 'L', 'VII A']],
        'santri-missing-nisn.xlsx',
        failRealPath: true,
    );

    $this->actingAs($proktor)
        ->post(route('students.import'), ['excel_file' => $missingNisnUpload])
        ->assertSessionHasErrors('excel_file');

    $sumatifUpload = makeUploadedXlsx(
        ['NIS', 'NISN *', 'Nama Santri', 'L/P', 'Sumatif 1'],
        [
            ['2025001', '0120000001', 'Ahmad Fulan', 'L', 88],
            ['', '0126999001', 'Santri Temp Win', 'L', 90],
        ],
        'sumatif-win.xlsx',
        failRealPath: true,
    );

    $this->actingAs($guru)
        ->post(route('grading.sumatif.import', $assignment), ['excel_file' => $sumatifUpload])
        ->assertRedirect(route('grading.sumatif', ['mapel' => 'FQH', 'kelas' => 'VII A']))
        ->assertSessionHas('status');

    $sasUpload = makeUploadedXlsx(
        ['NIS', 'NISN *', 'Nama Santri', 'L/P', 'Nilai PTS', 'Nilai PAS / SAS'],
        [
            ['2025001', '0120000001', 'Ahmad Fulan', 'L', '', 89],
            ['', '0126999001', 'Santri Temp Win', 'L', '', 94],
        ],
        'sas-win.xlsx',
        failRealPath: true,
    );

    $this->actingAs($guru)
        ->post(route('grading.sas.import', $assignment), ['excel_file' => $sasUpload])
        ->assertRedirect(route('grading.sas', ['mapel' => 'FQH', 'kelas' => 'VII A']))
        ->assertSessionHas('status');

    // Santri tanpa NIS tetap cocok lewat NISN saat impor nilai sumatif & PAS
    $tempFinal = FinalGrade::query()
        ->where('teaching_assignment_id', $assignment->id)
        ->where('student_id', $tempStudent->id)
        ->firstOrFail();

    expect($tempFinal->rph)->toBe(90)
        ->and($tempFinal->pas)->toBe(94);
});

it('mengabaikan perbedaan huruf besar dan kecil pada Kode Mapel saat impor Excel', function () {
    $this->seed();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();

    $upload = makeUploadedXlsx(
        ['Kode Mapel *', 'Nama Mata Pelajaran *', 'Kelompok Mapel *', 'Tingkat * (VII/VIII/IX)', 'KKM * (0-100)'],
        [
            ['fqh', 'Fikih Revisi', 'Al-Ulum al-Insyaniyyah', 'VII', 79],
            ['Fqh', 'Fikih Revisi', 'Al-Ulum al-Insyaniyyah', 'VIII', 81],
            ['klf-baru', 'Kaligrafi Baru', 'Seni Pesantren', 'VII', 77],
        ],
        'mapel-case.xlsx',
    );

    $this->actingAs($proktor)
        ->post(route('academic.subjects.import'), ['excel_file' => $upload])
        ->assertRedirect(route('academic.subjects'))
        ->assertSessionHas('status');

    $fqhMatches = Subject::query()->whereRaw('LOWER(code) = ?', ['fqh'])->with('gradeLevels')->get();
    expect($fqhMatches)->toHaveCount(1)
        ->and($fqhMatches->first()->code)->toBe('FQH')
        ->and($fqhMatches->first()->name)->toBe('Fikih Revisi')
        ->and($fqhMatches->first()->kkmForGrade('VII'))->toBe(79)
        ->and($fqhMatches->first()->kkmForGrade('VIII'))->toBe(81);

    $newSubject = Subject::query()->where('code', 'KLF-BARU')->first();
    expect($newSubject)->not->toBeNull()
        ->and($newSubject->name)->toBe('Kaligrafi Baru');
});
