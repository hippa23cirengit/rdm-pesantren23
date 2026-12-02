<?php

namespace App\Modules\Academic\Queries;

class AcademicPrototypeQuery
{
    /**
     * Data contoh fiktif untuk prototipe modul Lembaga & Guru.
     *
     * @return array<string, mixed>
     */
    public function get(?string $selectedClassroom = null): array
    {
        $activeClassroom = $selectedClassroom !== null && $selectedClassroom !== '' ? $selectedClassroom : 'VII A';

        $assignmentsByClassroom = [
            'VII A' => [
                ['code' => 'FQH-7', 'subject' => 'Fiqih', 'category' => "Al-Ulum Asy-Syar'iyyah", 'kkm' => 75, 'teacher' => 'Ustadz Salman Fulan, S.Pd.'],
                ['code' => 'AQD-7', 'subject' => 'Aqidah Akhlaq', 'category' => "Al-Ulum Asy-Syar'iyyah", 'kkm' => 75, 'teacher' => 'Ustadz Ahmad Fulan, M.Pd.'],
                ['code' => 'ARB-7', 'subject' => 'Bahasa Arab', 'category' => 'Al-Ulum Al-Insaniyah', 'kkm' => 72, 'teacher' => 'Ustadzah Fatimah Fulanah, S.Pd.I.'],
                ['code' => 'MTK-7', 'subject' => 'Matematika', 'category' => 'Al-Ulum Al-Kauniyah', 'kkm' => 70, 'teacher' => 'Ustadz Ridwan Fulan, S.Ag.'],
                ['code' => 'THF-7', 'subject' => 'Tahfidz Al-Quran', 'category' => 'Program Unggulan', 'kkm' => 78, 'teacher' => 'Ustadz Bilal Fulan, Al-Hafidz'],
            ],
            'VIII A' => [
                ['code' => 'FQH-8', 'subject' => 'Fiqih', 'category' => "Al-Ulum Asy-Syar'iyyah", 'kkm' => 75, 'teacher' => 'Ustadz Salman Fulan, S.Pd.'],
                ['code' => 'ARB-8', 'subject' => 'Bahasa Arab', 'category' => 'Al-Ulum Al-Insaniyah', 'kkm' => 75, 'teacher' => 'Ustadzah Fatimah Fulanah, S.Pd.I.'],
                ['code' => 'MTK-8', 'subject' => 'Matematika', 'category' => 'Al-Ulum Al-Kauniyah', 'kkm' => 72, 'teacher' => 'Ustadz Ridwan Fulan, S.Ag.'],
            ],
            'IX A' => [
                ['code' => 'FQH-9', 'subject' => 'Fiqih', 'category' => "Al-Ulum Asy-Syar'iyyah", 'kkm' => 78, 'teacher' => 'Ustadz Ahmad Fulan, M.Pd.'],
                ['code' => 'THF-9', 'subject' => 'Tahfidz Al-Quran', 'category' => 'Program Unggulan', 'kkm' => 80, 'teacher' => 'Ustadz Bilal Fulan, Al-Hafidz'],
            ],
        ];

        return [
            'school' => [
                'name' => 'MTs Persis 23 Cirengit',
                'nsm' => '121232040000',
                'npsn' => '20200000',
                'mudir' => 'Ustadz Ahmad Fulan, M.Pd.',
                'curriculum_head' => 'Ustadz Hasan Fulan, S.Pd.I.',
                'address' => 'Kabupaten Bandung, Jawa Barat',
                'phone' => '(022) 0000-0000',
            ],
            'period' => [
                'academic_year' => '2025/2026',
                'semester' => 'Ganjil',
                'report_date' => '20 Desember 2025',
                'weights' => ['nh' => 70, 'pts' => 0, 'pas' => 30],
                'promotion' => [
                    'min_attendance_percent' => 80,
                    'max_unfinished_subjects' => 2,
                    'min_attitude_score' => 70,
                ],
            ],
            'classrooms' => [
                ['name' => 'VII A', 'grade' => 'VII', 'homeroom' => 'Ustadz Salman Fulan, S.Pd.', 'student_count' => 28],
                ['name' => 'VIII A', 'grade' => 'VIII', 'homeroom' => 'Ustadzah Fatimah Fulanah, S.Pd.I.', 'student_count' => 26],
                ['name' => 'IX A', 'grade' => 'IX', 'homeroom' => 'Ustadz Ridwan Fulan, S.Ag.', 'student_count' => 24],
            ],
            'subjects' => [
                ['code' => 'FQH-7', 'name' => 'Fiqih', 'category' => "Al-Ulum Asy-Syar'iyyah", 'grade' => 'VII', 'kkm' => 75, 'teacher' => 'Ustadz Salman Fulan, S.Pd.'],
                ['code' => 'AQD-7', 'name' => 'Aqidah Akhlaq', 'category' => "Al-Ulum Asy-Syar'iyyah", 'grade' => 'VII', 'kkm' => 75, 'teacher' => 'Ustadz Ahmad Fulan, M.Pd.'],
                ['code' => 'ARB-7', 'name' => 'Bahasa Arab', 'category' => 'Al-Ulum Al-Insaniyah', 'grade' => 'VII', 'kkm' => 72, 'teacher' => 'Ustadzah Fatimah Fulanah, S.Pd.I.'],
                ['code' => 'MTK-7', 'name' => 'Matematika', 'category' => 'Al-Ulum Al-Kauniyah', 'grade' => 'VII', 'kkm' => 70, 'teacher' => 'Ustadz Ridwan Fulan, S.Ag.'],
                ['code' => 'THF-7', 'name' => 'Tahfidz Al-Quran', 'category' => 'Program Unggulan', 'grade' => 'VII', 'kkm' => 78, 'teacher' => 'Ustadz Bilal Fulan, Al-Hafidz'],
            ],
            'teachers' => [
                'Ustadz Ahmad Fulan, M.Pd.',
                'Ustadz Salman Fulan, S.Pd.',
                'Ustadzah Fatimah Fulanah, S.Pd.I.',
                'Ustadz Ridwan Fulan, S.Ag.',
                'Ustadz Bilal Fulan, Al-Hafidz',
            ],
            'selectedClassroom' => $activeClassroom,
            'assignments' => $assignmentsByClassroom[$activeClassroom] ?? $assignmentsByClassroom['VII A'],
        ];
    }
}
