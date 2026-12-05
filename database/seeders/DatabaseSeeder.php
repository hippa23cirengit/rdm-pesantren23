<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\AccessControl\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AccessControlSeeder::class,
        ]);

        $defaultPassword = Hash::make(User::DEFAULT_PASSWORD);

        // Akun Super Admin utama untuk pengujian lokal & demo.
        $superadmin = User::query()->firstOrCreate(
            ['nuptk' => User::SUPERADMIN_NUPTK],
            [
                'name' => 'Super Admin Utama',
                'email' => User::SUPERADMIN_EMAIL,
                'nik' => null,
                'password' => $defaultPassword,
                'is_active' => true,
                'is_system_superadmin' => true,
            ],
        );

        if (! $superadmin->is_system_superadmin) {
            $superadmin->forceFill(['is_system_superadmin' => true])->save();
        }

        $superadminRole = Role::query()->where('slug', 'superadmin')->first();
        if ($superadminRole !== null) {
            $superadmin->roles()->sync([$superadminRole->id]);
        }

        // Akun pengembang fiktif (bukan data asli madrasah) untuk pengujian lokal.
        $proktor = User::query()->firstOrCreate(
            ['email' => 'proktor@contoh.test'],
            [
                'name' => 'Proktor Contoh',
                'nuptk' => '9000000000000001',
                'nik' => '3200000000000001',
                'password' => $defaultPassword,
                'is_active' => true,
            ],
        );

        $proktorRole = Role::query()->where('slug', 'proktor')->first();
        if ($proktorRole !== null) {
            $proktor->roles()->sync([$proktorRole->id]);
        }

        // Akun contoh Guru Mapel merangkap Wali Kelas (bukan data asli madrasah).
        $guruWalas = User::query()->firstOrCreate(
            ['email' => 'guru@contoh.test'],
            [
                'name' => 'Ustadz Salman Fulan',
                'nuptk' => '9000000000000002',
                'nik' => '3200000000000002',
                'password' => $defaultPassword,
                'is_active' => true,
            ],
        );

        $guruWalasRoles = Role::query()->whereIn('slug', ['guru_mapel', 'wali_kelas'])->pluck('id');
        if ($guruWalasRoles->isNotEmpty()) {
            $guruWalas->roles()->sync($guruWalasRoles->all());
        }

        // Akun contoh Guru yang juga ditugaskan menjadi Admin RDM (multi-mode).
        $guruAdmin = User::query()->firstOrCreate(
            ['email' => 'guru.admin@contoh.test'],
            [
                'name' => 'Ustadz Hasan Fulan',
                'nuptk' => '9000000000000003',
                'nik' => '3200000000000003',
                'password' => $defaultPassword,
                'is_active' => true,
            ],
        );

        $guruAdminRoles = Role::query()->whereIn('slug', ['admin', 'guru_mapel'])->pluck('id');
        if ($guruAdminRoles->isNotEmpty()) {
            $guruAdmin->roles()->sync($guruAdminRoles->all());
        }

        $this->call([
            SchoolDataSeeder::class,
        ]);
    }
}
