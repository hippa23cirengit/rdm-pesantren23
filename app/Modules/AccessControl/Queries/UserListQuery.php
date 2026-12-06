<?php

namespace App\Modules\AccessControl\Queries;

use App\Models\User;
use App\Modules\AccessControl\Models\Role;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\File;
use Throwable;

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
     * @return list<array{filename: string, created_at: string, size: string, creator: string, is_latest: bool}>
     */
    public function backupArchives(): array
    {
        $directory = storage_path('app/backups');
        if (! File::isDirectory($directory)) {
            return [];
        }

        $timezone = (string) config('app.timezone', 'Asia/Jakarta');

        $entries = collect(File::files($directory))
            ->filter(static fn ($file): bool => str_ends_with($file->getFilename(), '.rdm'))
            ->map(function ($file) use ($timezone): array {
                $decoded = json_decode((string) File::get($file->getPathname()), true);
                $createdAt = $this->resolveArchiveTimestamp($decoded, $file->getMTime(), $timezone);
                $bytes = $file->getSize();
                $sizeLabel = $bytes >= 1024 * 1024
                    ? number_format($bytes / (1024 * 1024), 2).' MB'
                    : number_format(max(1, $bytes) / 1024, 1).' KB';

                return [
                    'timestamp' => $createdAt->getTimestamp(),
                    'filename' => $file->getFilename(),
                    'created_at' => $createdAt->format('d/m/Y H:i').($timezone === 'Asia/Jakarta' ? ' WIB' : ''),
                    'size' => $sizeLabel,
                    'creator' => is_array($decoded) && isset($decoded['created_by'])
                        ? (string) $decoded['created_by']
                        : 'Administrator',
                ];
            })
            ->sortByDesc('timestamp')
            ->values();

        return $entries->map(static fn (array $entry, int $index): array => [
            'filename' => $entry['filename'],
            'created_at' => $entry['created_at'],
            'size' => $entry['size'],
            'creator' => $entry['creator'],
            'is_latest' => $index === 0,
        ])->all();
    }

    private function resolveArchiveTimestamp(mixed $decoded, int $mtime, string $timezone): CarbonImmutable
    {
        if (is_array($decoded) && is_string($decoded['created_at'] ?? null) && $decoded['created_at'] !== '') {
            try {
                return CarbonImmutable::parse($decoded['created_at'])->setTimezone($timezone);
            } catch (Throwable) {
                // Fallback ke waktu modifikasi file jika metadata tanggal tidak valid
            }
        }

        return CarbonImmutable::createFromTimestamp($mtime, $timezone);
    }
}
