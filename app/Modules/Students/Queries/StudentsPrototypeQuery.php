<?php

namespace App\Modules\Students\Queries;

class StudentsPrototypeQuery
{
    /**
     * Data santri fiktif untuk prototipe modul Santri.
     *
     * @return array<string, mixed>
     */
    public function get(?string $selectedClassroom = null): array
    {
        $allStudents = [
            ['nis' => '2025001', 'nisn' => '0120000001', 'name' => 'Ahmad Fulan', 'gender' => 'L', 'birth' => 'Bandung, 10 Mei 2012', 'classroom' => 'VII A', 'origin_school' => 'SDN Contoh 01', 'status' => 'Aktif'],
            ['nis' => '2025002', 'nisn' => '0120000002', 'name' => 'Siti Fulanah', 'gender' => 'P', 'birth' => 'Bandung, 18 Juli 2012', 'classroom' => 'VII A', 'origin_school' => 'MI Contoh 02', 'status' => 'Aktif'],
            ['nis' => '2025003', 'nisn' => '0120000003', 'name' => 'Zaid Fulan', 'gender' => 'L', 'birth' => 'Garut, 03 Maret 2012', 'classroom' => 'VII A', 'origin_school' => 'SDN Contoh 03', 'status' => 'Aktif'],
            ['nis' => '2024014', 'nisn' => '0110000014', 'name' => 'Aisyah Fulanah', 'gender' => 'P', 'birth' => 'Bandung, 21 Agustus 2011', 'classroom' => 'VIII A', 'origin_school' => 'MI Contoh 01', 'status' => 'Aktif'],
            ['nis' => '2023009', 'nisn' => '0100000009', 'name' => 'Umar Fulan', 'gender' => 'L', 'birth' => 'Cimahi, 12 Januari 2010', 'classroom' => 'IX A', 'origin_school' => 'SDN Contoh 04', 'status' => 'Keluar'],
        ];

        $students = $selectedClassroom !== null && $selectedClassroom !== ''
            ? array_values(array_filter($allStudents, static fn (array $row): bool => $row['classroom'] === $selectedClassroom))
            : $allStudents;

        return [
            'classrooms' => ['VII A', 'VIII A', 'IX A'],
            'selectedClassroom' => $selectedClassroom ?? '',
            'students' => $students,
            'alumni_and_mutations' => [
                ['nis' => '2022001', 'name' => 'Hafidz Fulan', 'category' => 'Alumni (Lulus)', 'last_class' => 'IX A', 'date' => '20 Juni 2025', 'note' => 'Lulus Tahun Pelajaran 2024/2025', 'destination' => 'MA Persis Contoh', 'letter_no' => '001/SKL/MTs.23/2025'],
                ['nis' => '2023009', 'name' => 'Umar Fulan', 'category' => 'Mutasi Keluar', 'last_class' => 'IX A', 'date' => '15 Oktober 2025', 'note' => 'Pindah domisili keluarga', 'destination' => 'MTs Contoh Kota', 'letter_no' => '012/MTs.23/X/2025'],
            ],
            'transfers' => [
                ['nis' => '2025003', 'name' => 'Zaid Fulan', 'from' => 'VII A', 'to' => 'VII B', 'date' => '01 September 2025', 'reason' => 'Penyesuaian rombel asrama'],
            ],
        ];
    }
}
