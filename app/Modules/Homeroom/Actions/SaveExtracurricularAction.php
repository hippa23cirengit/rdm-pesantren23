<?php

namespace App\Modules\Homeroom\Actions;

use App\Models\User;
use App\Modules\AccessControl\Models\Permission;
use App\Modules\AccessControl\Models\Role;
use App\Modules\Homeroom\Models\Extracurricular;
use Illuminate\Support\Facades\DB;

class SaveExtracurricularAction
{
    /**
     * Tambah atau perbarui data master ekstrakurikuler serta sinkronkan peran pembinanya.
     *
     * @param  array{name: string, coordinator_id?: ?int, schedule?: ?string}  $data
     */
    public function execute(array $data, ?Extracurricular $extracurricular = null): Extracurricular
    {
        return DB::transaction(function () use ($data, $extracurricular): Extracurricular {
            $payload = [
                'name' => $data['name'],
                'coordinator_id' => $data['coordinator_id'] ?? null,
                'schedule' => $data['schedule'] ?? null,
            ];

            if ($extracurricular === null) {
                $extracurricular = Extracurricular::query()->create($payload);
            } else {
                $extracurricular->update($payload);
            }

            $this->syncCoordinatorRoles();

            return $extracurricular;
        });
    }

    public function syncCoordinatorRoles(): void
    {
        $role = Role::query()->firstOrCreate(
            ['slug' => 'pembina_ekskul'],
            [
                'name' => 'Pembina Ekstrakurikuler',
                'description' => 'Mengelola daftar peserta dan nilai ekstrakurikuler binaan.',
            ],
        );

        $permission = Permission::query()->firstOrCreate(
            ['slug' => 'homeroom.extracurricular.manage'],
            [
                'name' => 'Kelola Ekstrakurikuler & Kepribadian',
                'module' => 'Homeroom',
            ],
        );
        $role->permissions()->syncWithoutDetaching([$permission->id]);

        $previousUserIds = $role->users()->pluck('users.id')->map(static fn ($id): int => (int) $id)->all();
        $coordinatorIds = Extracurricular::query()
            ->whereNotNull('coordinator_id')
            ->pluck('coordinator_id')
            ->map(static fn ($id): int => (int) $id)
            ->unique()
            ->values()
            ->all();

        $role->users()->sync($coordinatorIds);

        foreach (array_unique(array_merge($previousUserIds, $coordinatorIds)) as $uid) {
            User::query()->find($uid)?->flushPermissionCache();
        }
    }
}
