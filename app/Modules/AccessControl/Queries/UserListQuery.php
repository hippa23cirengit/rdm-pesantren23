<?php

namespace App\Modules\AccessControl\Queries;

use App\Models\User;
use App\Modules\AccessControl\Models\Role;
use Illuminate\Database\Eloquent\Collection;

class UserListQuery
{
    /**
     * Ambil daftar pengguna beserta peran aktifnya.
     *
     * @return Collection<int, User>
     */
    public function users(): Collection
    {
        return User::query()
            ->with('roles:id,slug,name')
            ->orderBy('name')
            ->get();
    }

    /**
     * Ambil seluruh daftar peran beserta izin granularnya.
     *
     * @return Collection<int, Role>
     */
    public function roles(): Collection
    {
        return Role::query()
            ->with('permissions:id,slug,name,module')
            ->orderBy('id')
            ->get(['id', 'slug', 'name', 'description']);
    }

    /**
     * Data contoh daftar arsip backup untuk prototipe Administrasi.
     *
     * @return list<array<string, string>>
     */
    public function backupArchives(): array
    {
        return [
            ['filename' => 'rdm-persis23-2025-12-01-2200.rdm', 'created_at' => '01 Desember 2025, 22:00', 'size' => '1.8 MB', 'creator' => 'Proktor Contoh'],
            ['filename' => 'rdm-persis23-2025-11-15-1830.rdm', 'created_at' => '15 November 2025, 18:30', 'size' => '1.4 MB', 'creator' => 'Proktor Contoh'],
        ];
    }
}
