<?php

namespace App\Modules\Grading\Queries;

class GradingPrototypeQuery
{
    /**
     * Data contoh penilaian guru pengampu per mapel & kelas (gaya RDM + rumus .xlsb).
     *
     * @return array<string, mixed>
     */
    public function get(?string $subjectCode = null, ?string $classroom = null, ?string $tab = null): array
    {
        $subjectsMap = [
            'fqh' => ['code' => 'fqh', 'name' => 'Fiqih', 'kkm' => 75, 'hours' => 2],
            'aqd' => ['code' => 'aqd', 'name' => 'Aqidah Akhlaq', 'kkm' => 75, 'hours' => 2],
        ];

        $code = $subjectCode !== null && isset($subjectsMap[$subjectCode]) ? $subjectCode : 'fqh';
        $subject = $subjectsMap[$code];
        $activeClass = $classroom !== null && $classroom !== '' ? $classroom : 'VII A';
        $activeTab = $tab === 'beranda' ? 'beranda' : 'penilaian';

        return [
            'activeTab' => $activeTab,
            'activeAssignment' => [
                'code' => $subject['code'],
                'subject' => $subject['name'],
                'classroom' => $activeClass,
                'kkm' => $subject['kkm'],
                'hours_per_week' => $subject['hours'],
                'status' => in_array($activeClass, ['VIII A', 'IX A'], true) ? 'Terkirim' : 'Draft',
                'weights' => [
                    'sumatif_ratio' => 3,
                    'sumatif_percent' => 75,
                    'pts_ratio' => 0,
                    'pts_percent' => 0,
                    'sas_ratio' => 1,
                    'sas_percent' => 25,
                ],
            ],
            'rows' => [
                ['no' => 1, 'nis' => '2025001', 'nisn' => '0120000001', 'name' => 'Ahmad Fulan', 'gender' => 'L', 'nh1' => 84, 'nh2' => 86, 'nh3' => 88, 'rph' => 86, 'pts' => 0, 'pas' => 85, 'hpa' => 86, 'predicate' => 'B', 'passed' => true],
                ['no' => 2, 'nis' => '2025002', 'nisn' => '0120000002', 'name' => 'Siti Fulanah', 'gender' => 'P', 'nh1' => 92, 'nh2' => 94, 'nh3' => 90, 'rph' => 92, 'pts' => 0, 'pas' => 91, 'hpa' => 92, 'predicate' => 'A', 'passed' => true],
                ['no' => 3, 'nis' => '2025003', 'nisn' => '0120000003', 'name' => 'Zaid Fulan', 'gender' => 'L', 'nh1' => 70, 'nh2' => 72, 'nh3' => 74, 'rph' => 72, 'pts' => 0, 'pas' => 70, 'hpa' => 72, 'predicate' => 'C', 'passed' => false],
                ['no' => 4, 'nis' => '2025004', 'nisn' => '0120000004', 'name' => 'Maryam Fulanah', 'gender' => 'P', 'nh1' => 80, 'nh2' => 82, 'nh3' => 84, 'rph' => 82, 'pts' => 0, 'pas' => 82, 'hpa' => 82, 'predicate' => 'B', 'passed' => true],
            ],
        ];
    }
}
