<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Academic\Models\Curriculum;
use App\Modules\AccessControl\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CleanSetupSeeder extends Seeder
{
    /**
     * Isi database bersih: hanya peran, izin granular, dan satu akun Super Admin ber-NPSN sekolah.
     */
    public function run(): void
    {
        $this->call([
            AccessControlSeeder::class,
        ]);

        $superadmin = User::query()->firstOrCreate(
            ['nuptk' => User::SUPERADMIN_NUPTK],
            [
                'name' => 'Super Admin MTs Persis 23',
                'email' => User::SUPERADMIN_EMAIL,
                'nik' => null,
                'password' => Hash::make(User::DEFAULT_PASSWORD),
                'is_active' => true,
            ],
        );

        $superadminRole = Role::query()->where('slug', 'superadmin')->first();
        if ($superadminRole !== null) {
            $superadmin->roles()->sync([$superadminRole->id]);
        }

        Curriculum::ensureDefaultExists();
    }
}
