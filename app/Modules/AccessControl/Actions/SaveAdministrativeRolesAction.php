<?php

namespace App\Modules\AccessControl\Actions;

use App\Models\User;
use App\Modules\AccessControl\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaveAdministrativeRolesAction
{
    /**
     * Peran struktural/administratif yang dikelola di halaman Kelola Admin & Peran.
     *
     * @var list<string>
     */
    public const ADMIN_ROLE_SLUGS = ['superadmin', 'proktor', 'mudir'];

    public function __construct(private readonly RecordActivityAction $activity) {}

    /**
     * Simpan penetapan peran struktural pengguna tanpa mengubah peran mengajar atau wali kelas.
     *
     * @param  array<int|string, list<int|string>>  $assignmentsByUserId
     */
    public function execute(User $actor, array $assignmentsByUserId): void
    {
        $adminRoles = Role::query()
            ->whereIn('slug', self::ADMIN_ROLE_SLUGS)
            ->get()
            ->keyBy('id');

        $adminRoleIds = $adminRoles->keys()->map(static fn ($id): int => (int) $id)->all();

        $userManageRoleIds = Role::query()
            ->whereIn('slug', ['superadmin', 'proktor'])
            ->pluck('id')
            ->map(static fn ($id): int => (int) $id)
            ->all();

        $actorSelected = array_map('intval', $assignmentsByUserId[$actor->id] ?? []);
        $actorRetainsAdmin = array_intersect($actorSelected, $userManageRoleIds) !== [];

        if (! $actorRetainsAdmin) {
            throw ValidationException::withMessages([
                'assignments' => 'Anda tidak dapat mencabut hak akses Super Admin atau Proktor dari akun Anda sendiri.',
            ]);
        }

        DB::transaction(function () use ($adminRoleIds, $assignmentsByUserId): void {
            $activeUsers = User::query()
                ->where('is_active', true)
                ->with('roles:id')
                ->get();

            foreach ($activeUsers as $user) {
                $existingNonAdminRoleIds = $user->roles
                    ->pluck('id')
                    ->map(static fn ($id): int => (int) $id)
                    ->reject(static fn (int $roleId): bool => in_array($roleId, $adminRoleIds, true))
                    ->values()
                    ->all();

                $requestedAdminIds = array_values(array_intersect(
                    array_map('intval', $assignmentsByUserId[$user->id] ?? []),
                    $adminRoleIds,
                ));

                $user->roles()->sync(array_values(array_unique(array_merge($existingNonAdminRoleIds, $requestedAdminIds))));
                $user->flushPermissionCache();
            }
        });

        $this->activity->execute(
            $actor,
            $actor->name,
            'Admin',
            'Memperbarui penugasan peran admin dan pimpinan',
        );
    }
}
