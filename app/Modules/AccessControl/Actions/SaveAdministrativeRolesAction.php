<?php

namespace App\Modules\AccessControl\Actions;

use App\Models\User;
use App\Modules\AccessControl\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaveAdministrativeRolesAction
{
    /**
     * Peran struktural/administratif yang dapat ditugaskan di halaman Kelola Admin & Peran.
     *
     * @var list<string>
     */
    public const ADMIN_ROLE_SLUGS = ['admin', 'proktor', 'mudir'];

    public function __construct(private readonly RecordActivityAction $activity) {}

    /**
     * Simpan penetapan peran struktural pengguna tanpa mengubah peran mengajar atau wali kelas.
     *
     * @param  array<int|string, list<int|string>>  $assignmentsByUserId
     */
    public function execute(User $actor, array $assignmentsByUserId): void
    {
        $assignableRoleIds = Role::query()
            ->whereIn('slug', self::ADMIN_ROLE_SLUGS)
            ->pluck('id')
            ->map(static fn ($id): int => (int) $id)
            ->all();

        $superadminRoleId = Role::query()->where('slug', 'superadmin')->value('id');
        $superadminRoleInt = $superadminRoleId !== null ? (int) $superadminRoleId : null;

        $allAdminRoleIds = array_values(array_filter([
            ...$assignableRoleIds,
            $superadminRoleInt,
        ]));

        $lockedSuperAdminIds = User::query()
            ->where('is_system_superadmin', true)
            ->orWhereHas('roles', static fn ($query) => $query->where('slug', 'superadmin'))
            ->pluck('id')
            ->map(static fn ($id): int => (int) $id)
            ->all();

        if ($superadminRoleInt !== null) {
            foreach ($assignmentsByUserId as $userId => $requestedRoleIds) {
                $requestedInts = array_map('intval', $requestedRoleIds ?? []);
                if (in_array($superadminRoleInt, $requestedInts, true) && ! in_array((int) $userId, $lockedSuperAdminIds, true)) {
                    throw ValidationException::withMessages([
                        'assignments' => 'Peran Super Admin dikunci khusus untuk akun Super Admin Utama dan tidak dapat diberikan ke akun lain.',
                    ]);
                }
            }
        }

        $userManageRoleIds = Role::query()
            ->whereIn('slug', ['superadmin', 'admin', 'proktor'])
            ->pluck('id')
            ->map(static fn ($id): int => (int) $id)
            ->all();

        if (! $actor->isLockedSuperAdmin()) {
            $actorSelected = array_map('intval', $assignmentsByUserId[$actor->id] ?? []);
            $actorRetainsAdmin = array_intersect($actorSelected, $userManageRoleIds) !== [];

            if (! $actorRetainsAdmin) {
                throw ValidationException::withMessages([
                    'assignments' => 'Anda tidak dapat mencabut hak akses Admin RDM atau Proktor dari akun Anda sendiri.',
                ]);
            }
        }

        DB::transaction(function () use ($assignableRoleIds, $allAdminRoleIds, $superadminRoleInt, $assignmentsByUserId): void {
            $activeUsers = User::query()
                ->where('is_active', true)
                ->with('roles:id,slug')
                ->get();

            foreach ($activeUsers as $user) {
                $existingNonAdminRoleIds = $user->roles
                    ->pluck('id')
                    ->map(static fn ($id): int => (int) $id)
                    ->reject(static fn (int $roleId): bool => in_array($roleId, $allAdminRoleIds, true))
                    ->values()
                    ->all();

                $requestedAdminIds = array_values(array_intersect(
                    array_map('intval', $assignmentsByUserId[$user->id] ?? []),
                    $assignableRoleIds,
                ));

                $lockedRoles = $user->isLockedSuperAdmin() && $superadminRoleInt !== null
                    ? [$superadminRoleInt]
                    : [];

                $user->roles()->sync(array_values(array_unique(array_merge(
                    $existingNonAdminRoleIds,
                    $lockedRoles,
                    $requestedAdminIds,
                ))));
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
