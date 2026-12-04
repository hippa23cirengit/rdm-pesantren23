<?php

use App\Shared\Support\XlsxWorkbook;

it('menghasilkan file xlsx bergaris tabel rapi dan membacanya kembali dengan akurat', function () {
    $binary = XlsxWorkbook::buildBinary(
        title: 'TEMPLATE DATA SANTRI — RDM MTS PERSIS 23',
        subtitle: 'Isi mulai baris ke-5. Kolom bertanda * wajib diisi.',
        headers: ['NIS *', 'NISN', 'Nama Lengkap *', 'Nilai'],
        rows: [
            ['2026001', '0123456789', 'Ahmad Contoh', 88],
        ],
        emptyBorderedRows: 10,
        textColumns: [0, 1],
    );

    $tempPath = tempnam(sys_get_temp_dir(), 'test_xlsx_').'.xlsx';
    file_put_contents($tempPath, $binary);

    $zip = new ZipArchive;
    expect($zip->open($tempPath))->toBeTrue();
    $styles = $zip->getFromName('xl/styles.xml');
    $sheet = $zip->getFromName('xl/worksheets/sheet1.xml');
    $zip->close();

    // Pastikan gaya border tipis & header tersimpan di XML workbook
    expect($styles)->toContain('style="thin"')->toContain('FF0F766E')
        ->and($sheet)->toContain('s="4"')->toContain('s="5"')->toContain('s="3"');

    $rows = XlsxWorkbook::readRows($tempPath, 'xlsx');
    @unlink($tempPath);

    $headerIdx = XlsxWorkbook::detectHeaderRowIndex($rows, ['NIS', 'Nama Lengkap']);
    expect($headerIdx)->toBe(3)
        ->and($rows[$headerIdx + 1])->toBe(['2026001', '0123456789', 'Ahmad Contoh', '88']);
});

it('mengonversi format tanggal Excel serial maupun format lokal ke Y-m-d', function () {
    expect(XlsxWorkbook::parseDateValue('2014-02-14'))->toBe('2014-02-14')
        ->and(XlsxWorkbook::parseDateValue('14/02/2014'))->toBe('2014-02-14')
        ->and(XlsxWorkbook::parseDateValue('41684'))->toBe('2014-02-14')
        ->and(XlsxWorkbook::parseDateValue(''))->toBeNull();
});

it('melempar RuntimeException yang jelas jika path file xlsx kosong atau tidak ditemukan', function () {
    expect(fn () => XlsxWorkbook::readRows('', 'xlsx'))
        ->toThrow(RuntimeException::class, 'tidak ditemukan');
});
