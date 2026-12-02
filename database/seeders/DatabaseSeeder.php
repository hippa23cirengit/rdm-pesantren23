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

        // Akun pengembang fiktif (bukan data asli madrasah) untuk pengujian lokal.
        $proktor = User::query()->firstOrCreate(
            ['email' => 'proktor@contoh.test'],
            [
                'name' => 'Proktor Contoh',
                'nuptk' => '9000000000000001',
                'nik' => '3200000000000001',
                'password' => Hash::make('password'),
                'is_active' => true,
            ],
        );

        $proktorRole = Role::query()->where('slug', 'proktor')->first();
        if ($proktorRole !== null) {
            $proktor->roles()->syncWithoutDetaching([$proktorRole->id]);
        }

        // Akun contoh Guru Mapel merangkap Wali Kelas (bukan data asli madrasah).
        $guruWalas = User::query()->firstOrCreate(
            ['email' => 'guru@contoh.test'],
            [
                'name' => 'Ustadz Salman Fulan',
                'nuptk' => '9000000000000002',
                'nik' => '3200000000000002',
                'password' => Hash::make('password'),
                'is_active' => true,
            ],
        );

        $guruWalasRoles = Role::query()->whereIn('slug', ['guru_mapel', 'wali_kelas'])->pluck('id');
        if ($guruWalasRoles->isNotEmpty()) {
            $guruWalas->roles()->syncWithoutDetaching($guruWalasRoles->all());
        }
    }
}
