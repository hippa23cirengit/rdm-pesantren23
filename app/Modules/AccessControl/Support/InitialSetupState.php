<?php

namespace App\Modules\AccessControl\Support;

use App\Models\User;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\SchoolProfile;
use Illuminate\Support\Facades\Schema;

class InitialSetupState
{
    /**
     * Tentukan apakah instalasi baru masih membutuhkan aktivasi dan setup awal lembaga.
     * Terkunci permanen begitu ada minimal satu pengguna, profil sekolah, atau periode akademik.
     */
    public static function needsSetup(): bool
    {
        if (! Schema::hasTable('users') || ! Schema::hasTable('school_profiles') || ! Schema::hasTable('roles')) {
            return false;
        }

        if (User::query()->exists() || SchoolProfile::query()->exists()) {
            return false;
        }

        if (Schema::hasTable('academic_periods') && AcademicPeriod::query()->exists()) {
            return false;
        }

        return true;
    }
}
