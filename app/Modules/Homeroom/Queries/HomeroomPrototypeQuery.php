<?php

namespace App\Modules\Homeroom\Queries;

class HomeroomPrototypeQuery
{
    /**
     * Data contoh workspace wali kelas, status nilai, ekskul, kepribadian, & prestasi.
     *
     * @return array<string, mixed>
     */
    public function get(): array
    {
        return [
            'classroom' => 'VII A',
            'homeroom_teacher' => 'Ustadz Salman Fulan, S.Pd.',
            'progress_percent' => 60,
            'is_homeroom_locked' => false,
            'subject_progress' => [
                ['subject' => 'Fiqih', 'teacher' => 'Ustadz Salman Fulan, S.Pd.', 'filled' => '28/28', 'status' => 'Draft'],
                ['subject' => 'Aqidah Akhlaq', 'teacher' => 'Ustadz Ahmad Fulan, M.Pd.', 'filled' => '28/28', 'status' => 'Terkirim'],
                ['subject' => 'Bahasa Arab', 'teacher' => 'Ustadzah Fatimah Fulanah, S.Pd.I.', 'filled' => '28/28', 'status' => 'Terkirim'],
                ['subject' => 'Matematika', 'teacher' => 'Ustadz Ridwan Fulan, S.Ag.', 'filled' => '24/28', 'status' => 'Draft'],
                ['subject' => 'Tahfidz Al-Quran', 'teacher' => 'Ustadz Bilal Fulan, Al-Hafidz', 'filled' => '28/28', 'status' => 'Terkirim'],
            ],
            'extracurriculars_master' => [
                ['name' => 'Pramuka', 'coordinator' => 'Ustadz Salman Fulan, S.Pd.', 'schedule' => 'Sabtu, 13.30 WIB'],
                ['name' => 'Tahfidz Club', 'coordinator' => 'Ustadz Bilal Fulan, Al-Hafidz', 'schedule' => 'Rabu, 14.00 WIB'],
                ['name' => 'Pencak Silat', 'coordinator' => 'Ustadz Ridwan Fulan, S.Ag.', 'schedule' => 'Jumat, 15.30 WIB'],
            ],
            'extracurricular_members' => [
                ['nis' => '2025001', 'name' => 'Ahmad Fulan', 'classroom' => 'VII A', 'score' => 88, 'predicate' => 'Baik', 'note' => 'Aktif mengikuti latihan mingguan'],
                ['nis' => '2025002', 'name' => 'Siti Fulanah', 'classroom' => 'VII A', 'score' => 94, 'predicate' => 'Sangat Baik', 'note' => 'Menjadi pemimpin regu aktif'],
            ],
            'achievements' => [
                ['nis' => '2025002', 'name' => 'Siti Fulanah', 'type' => 'Non-Akademik', 'title' => 'Juara 1 Musabaqah Hifdzil Quran Tingkat Kecamatan', 'year' => '2025'],
                ['nis' => '2025001', 'name' => 'Ahmad Fulan', 'type' => 'Akademik', 'title' => 'Peringkat 2 Lomba Cerdas Cermat PAI', 'year' => '2025'],
            ],
            'students' => [
                [
                    'nis' => '2025001',
                    'nisn' => '0120000001',
                    'name' => 'Ahmad Fulan',
                    'gender' => 'L',
                    'birth' => 'Bandung, 10 Mei 2012',
                    'sick' => 1,
                    'permission' => 1,
                    'absent' => 0,
                    'ibadah' => 88,
                    'akhlaq' => 87,
                    'kerajinan' => 85,
                    'kedisiplinan' => 86,
                    'kerapihan' => 84,
                    'kebersihan' => 86,
                    'extracurricular' => 'Pramuka (88 / Baik)',
                    'attitude_avg' => 86,
                    'unfinished_count' => 0,
                    'note' => 'Ananda Ahmad Fulan menunjukkan kedisiplinan dan semangat belajar yang baik.',
                    'decision' => 'Memenuhi Syarat',
                ],
                [
                    'nis' => '2025002',
                    'nisn' => '0120000002',
                    'name' => 'Siti Fulanah',
                    'gender' => 'P',
                    'birth' => 'Bandung, 18 Juli 2012',
                    'sick' => 0,
                    'permission' => 0,
                    'absent' => 0,
                    'ibadah' => 94,
                    'akhlaq' => 93,
                    'kerajinan' => 92,
                    'kedisiplinan' => 91,
                    'kerapihan' => 90,
                    'kebersihan' => 92,
                    'extracurricular' => 'Tahfidz Club (94 / Sangat Baik)',
                    'attitude_avg' => 92,
                    'unfinished_count' => 0,
                    'note' => 'Ananda Siti Fulanah sangat tekun dan menjadi teladan di kelas.',
                    'decision' => 'Memenuhi Syarat',
                ],
                [
                    'nis' => '2025003',
                    'nisn' => '0120000003',
                    'name' => 'Zaid Fulan',
                    'gender' => 'L',
                    'birth' => 'Garut, 03 Maret 2012',
                    'sick' => 2,
                    'permission' => 1,
                    'absent' => 3,
                    'ibadah' => 78,
                    'akhlaq' => 77,
                    'kerajinan' => 75,
                    'kedisiplinan' => 74,
                    'kerapihan' => 76,
                    'kebersihan' => 76,
                    'extracurricular' => 'Pencak Silat (80 / Baik)',
                    'attitude_avg' => 76,
                    'unfinished_count' => 1,
                    'note' => 'Ananda Zaid Fulan perlu meningkatkan kehadiran dan mengulang materi Fiqih.',
                    'decision' => 'Perlu Pendampingan',
                ],
            ],
        ];
    }
}
