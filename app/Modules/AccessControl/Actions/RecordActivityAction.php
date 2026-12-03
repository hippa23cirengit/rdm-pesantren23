<?php

namespace App\Modules\AccessControl\Actions;

use App\Models\User;
use App\Modules\AccessControl\Models\ActivityLog;

class RecordActivityAction
{
    public function execute(
        ?User $user,
        string $actorLabel,
        string $level,
        string $description,
        string $status = 'Berhasil',
    ): ActivityLog {
        return ActivityLog::query()->create([
            'user_id' => $user?->id,
            'actor_label' => $actorLabel,
            'level' => $level,
            'description' => $description,
            'status' => $status,
        ]);
    }
}
