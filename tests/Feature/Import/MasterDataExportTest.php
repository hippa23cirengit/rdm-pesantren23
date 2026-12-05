<?php

use App\Models\User;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\Curriculum;
use App\Modules\Academic\Models\Subject;
use App\Modules\Academic\Models\SubjectGroup;
use App\Modules\Students\Models\Student;
use App\Shared\Support\XlsxWorkbook;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;

uses(RefreshDatabase::class);

/**
 * @return list<list<string>>
 */
function readExportedXlsxRows(string $binary): array
{
    $tmpPath = tempnam(sys_get_temp_dir(), 'exp_xlsx_').'.xlsx';
    file_put_contents($tmpPath, $binary);

    try {
        return XlsxWorkbook::readRows($tmpPath, 'xlsx');
    } finally {
        @unlink($tmpPath);
    }
}

function makeUploadedFileFromBinary(string $binary, string $filename): UploadedFile
{
    $tmpPath = tempnam(sys_get_temp_dir(), 'reimp_xlsx_').'.xlsx';
    file_put_contents($tmpPath, $binary);

    return new UploadedFile(
        $tmpPath,
        $filename,
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        null,
        true,
    );
}

it('membatasi akses export master data hanya untuk pengguna berizin', function () {
    $this->seed();
    $guru = User::query()->where('email', 'guru@contoh.test')->firstOrFail();

    $this->get('/pengguna/export-excel')->assertRedirect(route('login'));
    $this->get('/santri/export-excel')->assertRedirect(route('login'));
    $this->get('/lembaga/mapel/export-excel')->assertRedirect(route('login'));

    $this->actingAs($guru)->get('/pengguna/export-excel')->assertForbidden();
    $this->actingAs($guru)->get('/santri/export-excel')->assertForbidden();
    $this->actingAs($guru)->get('/lembaga/mapel/export-excel')->assertForbidden();
});

it('mengekspor data guru dengan header identik tabel import dan mendukung impor ulang round-trip', function () {
    $this->seed();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();

    $inactiveTeacher = User::query()->create([
        'name' => 'Ustadz Nonaktif Uji',
        'email' => 'nonaktif.uji@contoh.test',
        'nuptk' => '0011223344556677',
        'nik' => '3204000011112222',
        'password' => bcrypt('rahasia123'),
        'is_active' => false,
    ]);

    $this->actingAs($proktor)
        ->get(route('users.index'))
        ->assertOk()
        ->assertSee('Export Excel')
        ->assertSee(route('users.export'));

    $templateRows = readExportedXlsxRows(
        $this->actingAs($proktor)->get(route('users.template'))->assertOk()->streamedContent(),
    );

    $exportResponse = $this->actingAs($proktor)
        ->get(route('users.export'))
        ->assertOk()
        ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

    $exportRows = readExportedXlsxRows($exportResponse->streamedContent());
    $headerIdx = XlsxWorkbook::detectHeaderRowIndex($exportRows, ['Nama Lengkap', 'Alamat Email']);
    expect($headerIdx)->not->toBeNull();
    expect($exportRows[$headerIdx])->toBe($templateRows[3]);

    $dataRows = array_slice($exportRows, $headerIdx + 1);
    $matchedInactive = collect($dataRows)->first(
        static fn (array $row): bool => ($row[1] ?? '') === $inactiveTeacher->email,
    );

    expect($matchedInactive)->not->toBeNull()
        ->and($matchedInactive[0])->toBe('Ustadz Nonaktif Uji')
        ->and($matchedInactive[2])->toBe('0011223344556677')
        ->and($matchedInactive[3])->toBe('3204000011112222')
        ->and($matchedInactive[4])->toBe('TIDAK');

    // Filter pencarian ?q= hanya mengekspor baris yang cocok
    $filteredRows = readExportedXlsxRows(
        $this->actingAs($proktor)
            ->get(route('users.export', ['q' => 'nonaktif.uji@contoh.test']))
            ->assertOk()
            ->streamedContent(),
    );
    $filteredData = array_slice($filteredRows, 4);
    expect($filteredData)->toHaveCount(1)
        ->and($filteredData[0][1])->toBe('nonaktif.uji@contoh.test');

    // Round-trip: file hasil Export langsung valid untuk di-import ulang tanpa ubah struktur header
    $reimportBinary = XlsxWorkbook::buildBinary(
        title: 'UJI ROUND TRIP GURU',
        subtitle: 'Edit hasil export',
        headers: $exportRows[$headerIdx],
        rows: [
            ['Ustadz Nonaktif Revisi', 'nonaktif.uji@contoh.test', '0011223344556677', '3204000011112222', 'YA'],
        ],
        emptyBorderedRows: 0,
        textColumns: [2, 3],
    );

    $this->actingAs($proktor)
        ->post(route('users.import'), ['excel_file' => makeUploadedFileFromBinary($reimportBinary, 'export-guru.xlsx')])
        ->assertRedirect(route('users.index'))
        ->assertSessionHas('status');

    $inactiveTeacher->refresh();
    expect($inactiveTeacher->name)->toBe('Ustadz Nonaktif Revisi')
        ->and($inactiveTeacher->is_active)->toBeTrue();
});

it('mengekspor data santri dengan 23 kolom identik tabel import, menghormati filter rombel, dan mendukung round-trip', function () {
    $this->seed();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $c7a = Classroom::query()->where('name', 'VII A')->firstOrFail();
    $ahmad = Student::query()->where('nis', '2025001')->firstOrFail();
    $ahmad->update([
        'birth_date' => '2013-04-09',
        'accepted_date' => '2025-07-14',
        'father_name' => 'Fulan Ayah Uji',
        'father_job' => 'Guru / Dosen / Ustadz',
        'mother_name' => 'Fulanah Ibu Uji',
        'phone' => '081299990001',
    ]);

    $this->actingAs($proktor)
        ->get(route('students.index', ['rombel' => $c7a->id]))
        ->assertOk()
        ->assertSee('Export Excel')
        ->assertSee(route('students.export', ['rombel' => $c7a->id]));

    $templateRows = readExportedXlsxRows(
        $this->actingAs($proktor)->get(route('students.template'))->assertOk()->streamedContent(),
    );

    $exportResponse = $this->actingAs($proktor)
        ->get(route('students.export', ['rombel' => $c7a->id]))
        ->assertOk()
        ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

    $exportRows = readExportedXlsxRows($exportResponse->streamedContent());
    $headerIdx = XlsxWorkbook::detectHeaderRowIndex($exportRows, ['NISN', 'Nama Lengkap Santri']);
    expect($headerIdx)->not->toBeNull();
    expect($exportRows[$headerIdx])->toHaveCount(23)
        ->and($exportRows[$headerIdx])->toBe($templateRows[3]);

    $dataRows = array_slice($exportRows, $headerIdx + 1);
    expect($dataRows)->not->toBeEmpty();

    foreach ($dataRows as $row) {
        expect($row[4])->toBe('VII A');
    }

    $ahmadRow = collect($dataRows)->first(
        static fn (array $row): bool => ($row[1] ?? '') === $ahmad->nisn,
    );
    expect($ahmadRow)->not->toBeNull()
        ->and($ahmadRow[0])->toBe('2025001')
        ->and($ahmadRow[2])->toBe($ahmad->name)
        ->and($ahmadRow[6])->toBe('2013-04-09')
        ->and($ahmadRow[10])->toBe('081299990001')
        ->and($ahmadRow[13])->toBe('2025-07-14')
        ->and($ahmadRow[15])->toBe('Fulan Ayah Uji')
        ->and($ahmadRow[17])->toBe('Fulanah Ibu Uji');

    // Round-trip: hasil file Export asli langsung diunggah kembali tanpa error
    $this->actingAs($proktor)
        ->post(route('students.import'), [
            'excel_file' => makeUploadedFileFromBinary($exportResponse->streamedContent(), 'export-santri.xlsx'),
        ])
        ->assertRedirect(route('students.index'))
        ->assertSessionHas('status');
});

it('mengekspor data mata pelajaran per kurikulum dengan header identik tabel import dan mendukung round-trip', function () {
    $this->seed();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $defaultCurriculum = Curriculum::ensureDefaultExists();

    $customCurriculum = Curriculum::query()->create([
        'code' => 'K-UJI',
        'name' => 'Kurikulum Uji Export',
        'is_default' => false,
    ]);
    $customGroup = SubjectGroup::query()->create([
        'curriculum_id' => $customCurriculum->id,
        'name' => 'Kelompok Uji',
        'sort_order' => 1,
    ]);
    $customSubject = Subject::query()->create([
        'curriculum_id' => $customCurriculum->id,
        'subject_group_id' => $customGroup->id,
        'code' => 'UJI-EXP',
        'name' => 'Bahasa Uji',
        'kkm' => 78,
    ]);
    $customSubject->gradeLevels()->createMany([
        ['grade_level' => 'VII', 'kkm' => 76],
        ['grade_level' => 'VIII', 'kkm' => 80],
    ]);

    $this->actingAs($proktor)
        ->get(route('academic.subjects', ['kurikulum' => $customCurriculum->id]))
        ->assertOk()
        ->assertSee('Export Excel')
        ->assertSee(route('academic.subjects.export', ['kurikulum' => $customCurriculum->id]));

    $templateRows = readExportedXlsxRows(
        $this->actingAs($proktor)->get(route('academic.subjects.template'))->assertOk()->streamedContent(),
    );

    $exportResponse = $this->actingAs($proktor)
        ->get(route('academic.subjects.export', ['kurikulum' => $customCurriculum->id]))
        ->assertOk()
        ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

    $exportRows = readExportedXlsxRows($exportResponse->streamedContent());
    $headerIdx = XlsxWorkbook::detectHeaderRowIndex($exportRows, ['Kode Mapel', 'Nama Mata Pelajaran']);
    expect($headerIdx)->not->toBeNull();
    expect($exportRows[$headerIdx])->toBe($templateRows[3]);

    $dataRows = array_slice($exportRows, $headerIdx + 1);
    expect($dataRows)->toHaveCount(2)
        ->and($dataRows[0])->toBe(['UJI-EXP', 'Bahasa Uji', 'Kelompok Uji', 'VII', '76'])
        ->and($dataRows[1])->toBe(['UJI-EXP', 'Bahasa Uji', 'Kelompok Uji', 'VIII', '80']);

    $defaultExportRows = readExportedXlsxRows(
        $this->actingAs($proktor)
            ->get(route('academic.subjects.export', ['kurikulum' => $defaultCurriculum->id]))
            ->assertOk()
            ->streamedContent(),
    );
    $defaultCodes = collect(array_slice($defaultExportRows, 4))->pluck(0)->all();
    expect($defaultCodes)->not->toContain('UJI-EXP');

    // Round-trip: hasil export diunggah kembali ke kurikulum terkait
    $this->actingAs($proktor)
        ->post(route('academic.subjects.import'), [
            'curriculum_id' => $customCurriculum->id,
            'excel_file' => makeUploadedFileFromBinary($exportResponse->streamedContent(), 'export-mapel.xlsx'),
        ])
        ->assertRedirect(route('academic.subjects', ['kurikulum' => $customCurriculum->id]))
        ->assertSessionHas('status');
});
