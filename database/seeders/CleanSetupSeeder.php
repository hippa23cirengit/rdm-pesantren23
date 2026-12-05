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
                'name' => 'Super Admin Utama',
                'email' => User::SUPERADMIN_EMAIL,
                'nik' => null,
                'password' => Hash::make(User::DEFAULT_PASSWORD),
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

        Curriculum::ensureDefaultExists();
    }
}
