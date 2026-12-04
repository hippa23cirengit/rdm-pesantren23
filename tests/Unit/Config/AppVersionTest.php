<?php

use Tests\TestCase;

uses(TestCase::class);

it('memiliki versi aplikasi berformat SemVer valid yang tercatat di CHANGELOG dan release-notes', function () {
    $version = config('app.version');

    expect($version)->toBeString()
        ->and(preg_match('/^\d+\.\d+\.\d+(?:-[0-9A-Za-z.-]+)?$/', $version))->toBe(1);

    $changelog = file_get_contents(base_path('CHANGELOG.md'));

    expect($changelog)->toBeString()
        ->and($changelog)->toContain("## {$version} (")
        ->and($changelog)->toContain('## 0.1.0 (')
        ->and($changelog)->toContain('## 0.1.9 (');

    $releaseNotesJson = file_get_contents(resource_path('data/release-notes.json'));
    $releaseNotes = json_decode((string) $releaseNotesJson, true);

    expect($releaseNotes)->toBeArray()
        ->and(collect($releaseNotes)->pluck('version')->all())->toContain($version, '1.0.0', '0.1.0');
});
