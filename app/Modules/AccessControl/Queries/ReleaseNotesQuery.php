<?php

namespace App\Modules\AccessControl\Queries;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;

class ReleaseNotesQuery
{
    /**
     * Ambil seluruh catatan rilis ramah pengguna yang tersinkronisasi dengan GitHub Releases.
     *
     * @return array{
     *     activeVersion: string,
     *     currentRelease: array<string, mixed>|null,
     *     previousReleases: list<array<string, mixed>>,
     *     totalCount: int
     * }
     */
    public function get(): array
    {
        $activeVersion = (string) config('app.version', '1.0.0');
        $path = resource_path('data/release-notes.json');

        $raw = File::exists($path) ? json_decode((string) File::get($path), true) : [];
        $items = is_array($raw) ? array_values(array_filter($raw, static fn (mixed $item): bool => is_array($item))) : [];

        $normalized = array_map(static function (array $item): array {
            $dateRaw = (string) ($item['date'] ?? '');
            $formattedDate = $dateRaw !== ''
                ? Carbon::parse($dateRaw)->locale('id')->translatedFormat('d F Y')
                : '—';

            return [
                'version' => (string) ($item['version'] ?? '0.0.0'),
                'date' => $dateRaw,
                'formatted_date' => $formattedDate,
                'summary' => (string) ($item['summary'] ?? ''),
                'changed' => array_values(array_map('strval', (array) ($item['changed'] ?? []))),
                'improvements' => array_values(array_map('strval', (array) ($item['improvements'] ?? []))),
                'contributors' => (string) ($item['contributors'] ?? ''),
            ];
        }, $items);

        $currentRelease = null;
        $previousReleases = [];

        foreach ($normalized as $release) {
            if ($currentRelease === null && $release['version'] === $activeVersion) {
                $currentRelease = $release;

                continue;
            }

            $previousReleases[] = $release;
        }

        if ($currentRelease === null && $normalized !== []) {
            $currentRelease = array_shift($previousReleases);
        }

        return [
            'activeVersion' => $activeVersion,
            'currentRelease' => $currentRelease,
            'previousReleases' => $previousReleases,
            'totalCount' => count($normalized),
        ];
    }
}
