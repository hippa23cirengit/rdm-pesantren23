<?php

namespace Database\Seeders;

use App\Modules\AccessControl\Models\Permission;
use App\Modules\AccessControl\Models\Role;
use Illuminate\Database\Seeder;

class AccessControlSeeder extends Seeder
{
    /**
     * Isi data awal peran dan izin granular RDM MTs Persis 23.
     */
    public function run(): void
    {
        $permissions = [
            ['slug' => 'access_control.users.manage', 'name' => 'Kelola Pengguna & Hak Akses', 'module' => 'AccessControl'],
            ['slug' => 'academic.settings.manage', 'name' => 'Kelola Profil, Periode & Pengaturan Nilai', 'module' => 'Academic'],
            ['slug' => 'academic.subjects.manage', 'name' => 'Kelola Rombel, Mapel, KKM & Pengampu', 'module' => 'Academic'],
            ['slug' => 'students.records.manage', 'name' => 'Kelola Data Induk & Mutasi Santri', 'module' => 'Students'],
            ['slug' => 'grading.scores.input', 'name' => 'Input Nilai Mata Pelajaran', 'module' => 'Grading'],
            ['slug' => 'grading.scores.submit', 'name' => 'Kirim & Kunci Nilai Mata Pelajaran', 'module' => 'Grading'],
            ['slug' => 'grading.scores.unlock', 'name' => 'Buka Kunci Nilai Mata Pelajaran', 'module' => 'Grading'],
            ['slug' => 'homeroom.progress.view', 'name' => 'Pantau Progres Pengisian Nilai', 'module' => 'Homeroom'],
            ['slug' => 'homeroom.attendance.manage', 'name' => 'Kelola Absensi Santri', 'module' => 'Homeroom'],
            ['slug' => 'homeroom.extracurricular.manage', 'name' => 'Kelola Ekstrakurikuler & Kepribadian', 'module' => 'Homeroom'],
            ['slug' => 'homeroom.notes.edit', 'name' => 'Kelola Catatan Wali Kelas & Kenaikan', 'module' => 'Homeroom'],
            ['slug' => 'report_cards.ledger.view', 'name' => 'Lihat & Unduh Leger Nilai', 'module' => 'ReportCards'],
            ['slug' => 'report_cards.ledger.view_all', 'name' => 'Lihat Leger & Arsip Seluruh Kelas', 'module' => 'ReportCards'],
            ['slug' => 'report_cards.pdf.export', 'name' => 'Cetak PDF Rapor Santri', 'module' => 'ReportCards'],
        ];

        $permissionIdsBySlug = [];
        foreach ($permissions as $permissionData) {
            $permission = Permission::query()->updateOrCreate(
                ['slug' => $permissionData['slug']],
                [
                    'name' => $permissionData['name'],
                    'module' => $permissionData['module'],
                ],
            );
            $permissionIdsBySlug[$permission->slug] = $permission->id;
        }

        $fullAdminPermissions = [
            'access_control.users.manage',
            'academic.settings.manage',
            'academic.subjects.manage',
            'students.records.manage',
            'grading.scores.unlock',
            'homeroom.progress.view',
            'homeroom.extracurricular.manage',
            'report_cards.ledger.view',
            'report_cards.ledger.view_all',
            'report_cards.pdf.export',
        ];

        $roles = [
            [
                'slug' => 'superadmin',
                'name' => 'Super Admin',
                'description' => 'Akun utama tunggal berbasis NPSN madrasah dengan akses penuh dan kredensial login terkunci.',
                'permissions' => $fullAdminPermissions,
            ],
            [
                'slug' => 'admin',
                'name' => 'Admin RDM',
                'description' => 'Admin operasional RDM untuk guru atau staf yang diberi hak akses setara Super Admin.',
                'permissions' => $fullAdminPermissions,
            ],
            [
                'slug' => 'proktor',
                'name' => 'Proktor / Kepala TU',
                'description' => 'Mengelola konfigurasi akademik, data master, akun, status nilai, dan cetak rapor.',
                'permissions' => $fullAdminPermissions,
            ],
            [
                'slug' => 'guru_mapel',
                'name' => 'Guru Mata Pelajaran',
                'description' => 'Menginput dan mengirim nilai mata pelajaran pada rombel yang diampu.',
                'permissions' => [
                    'grading.scores.input',
                    'grading.scores.submit',
                ],
            ],
            [
                'slug' => 'wali_kelas',
                'name' => 'Wali Kelas',
                'description' => 'Memantau progres nilai, mengisi rekap wali kelas, serta mencetak leger dan rapor.',
                'permissions' => [
                    'grading.scores.unlock',
                    'homeroom.progress.view',
                    'homeroom.attendance.manage',
                    'homeroom.extracurricular.manage',
                    'homeroom.notes.edit',
                    'report_cards.ledger.view',
                    'report_cards.pdf.export',
                ],
            ],
            [
                'slug' => 'pembina_ekskul',
                'name' => 'Pembina Ekstrakurikuler',
                'description' => 'Mengelola daftar peserta dan nilai ekstrakurikuler binaan.',
                'permissions' => [
                    'homeroom.extracurricular.manage',
                ],
            ],
            [
                'slug' => 'mudir',
                'name' => 'Mudir / Kepala Madrasah',
                'description' => 'Memantau progres pengisian nilai dan melihat rekap leger kelas.',
                'permissions' => [
                    'homeroom.progress.view',
                    'report_cards.ledger.view',
                    'report_cards.ledger.view_all',
                ],
            ],
        ];

        foreach ($roles as $roleData) {
            $role = Role::query()->updateOrCreate(
                ['slug' => $roleData['slug']],
                [
                    'name' => $roleData['name'],
                    'description' => $roleData['description'],
                ],
            );

            $permissionIds = array_map(
                static fn (string $slug): int => $permissionIdsBySlug[$slug],
                $roleData['permissions'],
            );

            $role->permissions()->sync($permissionIds);
        }
    }
}
