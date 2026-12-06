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
            'actor_label' => mb_strimwidth(trim($actorLabel), 0, 150, '...', 'UTF-8'),
            'level' => mb_strimwidth(trim($level), 0, 40, '...', 'UTF-8'),
            'description' => mb_strimwidth(trim($description), 0, 255, '...', 'UTF-8'),
            'status' => mb_strimwidth(trim($status), 0, 20, '', 'UTF-8'),
        ]);
    }
}
