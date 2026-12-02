<?php

namespace App\Modules\ReportCards\Queries;

class ReportCardsPrototypeQuery
{
    /**
     * Data contoh fiktif untuk prototipe modul Rapor & Pengaturan Cetak.
     *
     * @return array<string, mixed>
     */
    public function get(): array
    {
        return [
            'classroom' => 'VII A',
            'period' => '2025/2026 • Semester Ganjil',
            'report_date' => '20 Desember 2025',
            'print_settings' => [
                'place' => 'Kabupaten Bandung',
                'date' => '2025-12-20',
                'watermark_text' => 'MTs Persis 23 Cirengit',
                'show_watermark' => false,
                'top_rank_limit' => 5,
            ],
            'students_for_print' => [
                ['nis' => '2025001', 'nisn' => '0120000001', 'name' => 'Ahmad Fulan', 'gender' => 'L', 'birth' => 'Bandung, 10 Mei 2012'],
                ['nis' => '2025002', 'nisn' => '0120000002', 'name' => 'Siti Fulanah', 'gender' => 'P', 'birth' => 'Bandung, 18 Juli 2012'],
                ['nis' => '2025003', 'nisn' => '0120000003', 'name' => 'Zaid Fulan', 'gender' => 'L', 'birth' => 'Garut, 03 Maret 2012'],
                ['nis' => '2025004', 'nisn' => '0120000004', 'name' => 'Maryam Fulanah', 'gender' => 'P', 'birth' => 'Bandung, 14 November 2012'],
            ],
            'ledger_rows' => [
                ['rank' => 1, 'nis' => '2025002', 'name' => 'Siti Fulanah', 'fqh' => 92, 'aqd' => 90, 'arb' => 89, 'mtk' => 88, 'thf' => 95, 'total' => 454, 'avg' => '90.8', 'sia' => '0/0/0'],
                ['rank' => 2, 'nis' => '2025001', 'name' => 'Ahmad Fulan', 'fqh' => 86, 'aqd' => 85, 'arb' => 84, 'mtk' => 82, 'thf' => 88, 'total' => 425, 'avg' => '85.0', 'sia' => '1/1/0'],
                ['rank' => 3, 'nis' => '2025004', 'name' => 'Maryam Fulanah', 'fqh' => 82, 'aqd' => 84, 'arb' => 80, 'mtk' => 79, 'thf' => 86, 'total' => 411, 'avg' => '82.2', 'sia' => '0/1/0'],
                ['rank' => 4, 'nis' => '2025003', 'name' => 'Zaid Fulan', 'fqh' => 71, 'aqd' => 76, 'arb' => 74, 'mtk' => 72, 'thf' => 79, 'total' => 372, 'avg' => '74.4', 'sia' => '2/1/3'],
            ],
            'preview_student' => [
                'name' => 'Ahmad Fulan',
                'nis' => '2025001',
                'nisn' => '0120000001',
                'classroom' => 'VII A',
                'rank' => '2 dari 28 Santri',
                'scores' => [
                    ['category' => "Al-Ulum Asy-Syar'iyyah", 'subject' => 'Fiqih', 'kkm' => 75, 'score' => 86, 'words' => 'Delapan Puluh Enam', 'predicate' => 'B', 'class_avg' => 82.8],
                    ['category' => "Al-Ulum Asy-Syar'iyyah", 'subject' => 'Aqidah Akhlaq', 'kkm' => 75, 'score' => 85, 'words' => 'Delapan Puluh Lima', 'predicate' => 'B', 'class_avg' => 83.8],
                    ['category' => 'Al-Ulum Al-Insaniyah', 'subject' => 'Bahasa Arab', 'kkm' => 72, 'score' => 84, 'words' => 'Delapan Puluh Empat', 'predicate' => 'B', 'class_avg' => 81.8],
                    ['category' => 'Al-Ulum Al-Kauniyah', 'subject' => 'Matematika', 'kkm' => 70, 'score' => 82, 'words' => 'Delapan Puluh Dua', 'predicate' => 'B', 'class_avg' => 80.2],
                    ['category' => 'Program Unggulan', 'subject' => 'Tahfidz Al-Quran', 'kkm' => 78, 'score' => 88, 'words' => 'Delapan Puluh Delapan', 'predicate' => 'B', 'class_avg' => 87.0],
                ],
                'extracurriculars' => [
                    ['name' => 'Pramuka', 'score' => 88, 'predicate' => 'Baik'],
                ],
                'personalities' => [
                    ['aspect' => 'Ketaatan Beribadah', 'score' => 88, 'predicate' => 'Baik'],
                    ['aspect' => 'Akhlaq', 'score' => 87, 'predicate' => 'Baik'],
                    ['aspect' => 'Kerajinan', 'score' => 85, 'predicate' => 'Baik'],
                    ['aspect' => 'Kedisiplinan', 'score' => 86, 'predicate' => 'Baik'],
                    ['aspect' => 'Kerapihan', 'score' => 84, 'predicate' => 'Baik'],
                    ['aspect' => 'Kebersihan', 'score' => 86, 'predicate' => 'Baik'],
                ],
                'attendance' => ['sick' => 1, 'permission' => 1, 'absent' => 0],
                'homeroom_note' => 'Ananda Ahmad Fulan menunjukkan kedisiplinan dan semangat belajar yang baik. Pertahankan capaian pada semester berikutnya.',
            ],
        ];
    }
}
