<?php

namespace App\Modules\AccessControl\Support;

use App\Models\User;
use App\Modules\Academic\Models\SchoolProfile;
use Illuminate\Support\Facades\Schema;

class InitialSetupState
{
    /**
     * Tentukan apakah instalasi baru masih membutuhkan aktivasi dan setup awal lembaga.
     */
    public static function needsSetup(): bool
    {
        if (! Schema::hasTable('users') || ! Schema::hasTable('school_profiles') || ! Schema::hasTable('roles')) {
            return false;
        }

        if (SchoolProfile::query()->whereNotNull('setup_completed_at')->exists()) {
            return false;
        }

        if (User::query()->where('is_system_superadmin', true)->exists()) {
            return false;
        }

        return User::query()
            ->whereHas('roles', static fn ($query) => $query->where('slug', 'superadmin'))
            ->doesntExist();
    }
}
