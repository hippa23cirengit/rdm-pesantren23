<?php

namespace App\Modules\AccessControl\Queries;

use App\Models\User;
use App\Modules\AccessControl\Models\Role;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\File;

class UserListQuery
{
    /**
     * Ambil daftar pengguna beserta peran aktifnya dengan filter pencarian opsional.
     *
     * @return Collection<int, User>
     */
    public function users(?string $search = null): Collection
    {
        $keyword = trim((string) $search);

        return User::query()
            ->with('roles:id,slug,name')
            ->when($keyword !== '', function ($query) use ($keyword): void {
                $like = '%'.$keyword.'%';
                $query->where(function ($subQuery) use ($like): void {
                    $subQuery->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('nuptk', 'like', $like)
                        ->orWhere('nik', 'like', $like);
                });
            })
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
     * Baca daftar arsip backup `.rdm` yang tersimpan pada penyimpanan lokal aplikasi.
     *
     * @return list<array<string, string>>
     */
    public function backupArchives(): array
    {
        $directory = storage_path('app/backups');
        if (! File::isDirectory($directory)) {
            return [];
        }

        $files = collect(File::files($directory))
            ->filter(static fn ($file): bool => str_ends_with($file->getFilename(), '.rdm'))
            ->sortByDesc(static fn ($file): int => $file->getMTime())
            ->values();

        return $files->map(static function ($file): array {
            $decoded = json_decode((string) File::get($file->getPathname()), true);
            $bytes = $file->getSize();
            $sizeLabel = $bytes >= 1024 * 1024
                ? number_format($bytes / (1024 * 1024), 2).' MB'
                : number_format(max(1, $bytes) / 1024, 1).' KB';

            return [
                'filename' => $file->getFilename(),
                'created_at' => date('d/m/Y H:i', $file->getMTime()),
                'size' => $sizeLabel,
                'creator' => is_array($decoded) && isset($decoded['created_by'])
                    ? (string) $decoded['created_by']
                    : 'Administrator',
            ];
        })->all();
    }
}
