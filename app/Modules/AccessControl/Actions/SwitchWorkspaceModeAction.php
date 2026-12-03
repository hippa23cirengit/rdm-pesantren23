<?php

namespace App\Modules\AccessControl\Actions;

use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Session\Session;

class SwitchWorkspaceModeAction
{
    public function __construct(
        private readonly ResolveWorkspaceModeAction $resolver,
    ) {}

    /**
     * Alihkan mode kerja aktif pada sesi pengguna setelah memverifikasi izin terkait.
     */
    public function execute(User $user, string $targetMode, Session $session): string
    {
        $context = $this->resolver->execute($user);

        if ($targetMode === 'admin' && ! $context['canAdmin']) {
            throw new AuthorizationException('Anda tidak memiliki izin untuk membuka Mode Admin.');
        }

        if ($targetMode === 'guru' && ! $context['canGuru']) {
            throw new AuthorizationException('Anda tidak memiliki izin untuk membuka Mode Guru.');
        }

        $session->put('workspace_mode', $targetMode);

        return $targetMode;
    }
}
