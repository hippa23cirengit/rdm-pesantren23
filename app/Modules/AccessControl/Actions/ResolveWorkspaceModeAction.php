<?php

namespace App\Modules\AccessControl\Actions;

use App\Models\User;

class ResolveWorkspaceModeAction
{
    /**
     * Tentukan mode kerja aktif (admin, guru, atau monitoring) berdasarkan izin granular pengguna.
     *
     * @return array{mode: string, canAdmin: bool, canGuru: bool, canSwitch: bool}
     */
    public function execute(User $user, ?string $preferredMode = null): array
    {
        $canAdmin = $user->hasPermission('academic.settings.manage')
            || $user->hasPermission('access_control.users.manage');

        $hasPureEkskulDuty = ! $canAdmin
            && $user->hasPermission('homeroom.extracurricular.manage');

        $canGuru = $user->hasPermission('grading.scores.input')
            || $user->hasPermission('homeroom.attendance.manage')
            || $user->hasPermission('homeroom.notes.edit')
            || $hasPureEkskulDuty;

        $canSwitch = $canAdmin && $canGuru;

        if ($canSwitch) {
            $mode = $preferredMode === 'guru' ? 'guru' : 'admin';
        } elseif ($canAdmin) {
            $mode = 'admin';
        } elseif ($canGuru) {
            $mode = 'guru';
        } else {
            $mode = 'monitoring';
        }

        return [
            'mode' => $mode,
            'canAdmin' => $canAdmin,
            'canGuru' => $canGuru,
            'canSwitch' => $canSwitch,
        ];
    }
}
