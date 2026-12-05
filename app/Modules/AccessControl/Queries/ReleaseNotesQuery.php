<?php

namespace App\Modules\AccessControl\Queries;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;

class ReleaseNotesQuery
{
    public const PREVIOUS_RELEASES_LIMIT = 5;

    /**
     * Ambil catatan rilis aktif beserta maksimal 5 arsip versi sebelumnya.
     *
     * @return array{
     *     activeVersion: string,
     *     currentRelease: array<string, mixed>|null,
     *     previousReleases: list<array<string, mixed>>,
     *     previousLimit: int,
     *     totalPreviousCount: int,
     *     hiddenPreviousCount: int,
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
            $version = (string) ($item['version'] ?? '0.0.0');
            $dateRaw = (string) ($item['date'] ?? '');
            $formattedDate = $dateRaw !== ''
                ? Carbon::parse($dateRaw)->locale('id')->translatedFormat('d F Y')
                : '—';
            $releaseType = self::resolveReleaseType($version, $item['type'] ?? null);

            return [
                'version' => $version,
                'date' => $dateRaw,
                'formatted_date' => $formattedDate,
                'type' => $releaseType['type'],
                'type_label' => $releaseType['label'],
                'type_variant' => $releaseType['variant'],
                'summary' => (string) ($item['summary'] ?? ''),
                'changed' => array_values(array_map('strval', (array) ($item['changed'] ?? []))),
                'improvements' => array_values(array_map('strval', (array) ($item['improvements'] ?? []))),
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

        $totalPreviousCount = count($previousReleases);
        $visiblePreviousReleases = array_slice($previousReleases, 0, self::PREVIOUS_RELEASES_LIMIT);

        return [
            'activeVersion' => $activeVersion,
            'currentRelease' => $currentRelease,
            'previousReleases' => $visiblePreviousReleases,
            'previousLimit' => self::PREVIOUS_RELEASES_LIMIT,
            'totalPreviousCount' => $totalPreviousCount,
            'hiddenPreviousCount' => max(0, $totalPreviousCount - count($visiblePreviousReleases)),
            'totalCount' => count($normalized),
        ];
    }

    /**
     * Tentukan label dan warna badge jenis pembaruan dari nomor SemVer (atau override eksplisit).
     *
     * @return array{type: string, label: string, variant: string}
     */
    public static function resolveReleaseType(string $version, mixed $explicitType = null): array
    {
        $type = is_string($explicitType) ? strtolower(trim($explicitType)) : '';

        if (! in_array($type, ['major', 'minor', 'patch', 'prerelease'], true)) {
            $type = self::inferSemVerType($version);
        }

        return match ($type) {
            'major' => [
                'type' => 'major',
                'label' => 'Major Update',
                'variant' => 'secondary',
            ],
            'minor' => [
                'type' => 'minor',
                'label' => 'Minor Update',
                'variant' => 'info',
            ],
            'patch' => [
                'type' => 'patch',
                'label' => 'Patch',
                'variant' => 'warning',
            ],
            default => [
                'type' => 'prerelease',
                'label' => 'Pra-Rilis',
                'variant' => 'neutral',
            ],
        };
    }

    private static function inferSemVerType(string $version): string
    {
        if (preg_match('/^v?(\d+)\.(\d+)\.(\d+)/i', trim($version), $matches) !== 1) {
            return 'patch';
        }

        $major = (int) $matches[1];
        $minor = (int) $matches[2];
        $patch = (int) $matches[3];

        if ($major === 0) {
            return 'prerelease';
        }

        if ($minor === 0 && $patch === 0) {
            return 'major';
        }

        if ($patch === 0) {
            return 'minor';
        }

        return 'patch';
    }
}
