<?php

use Tests\TestCase;

uses(TestCase::class);

it('memiliki versi aplikasi berformat SemVer valid yang tercatat di CHANGELOG', function () {
    $version = config('app.version');

    expect($version)->toBeString()
        ->and(preg_match('/^\d+\.\d+\.\d+(?:-[0-9A-Za-z.-]+)?$/', $version))->toBe(1);

    $changelog = file_get_contents(base_path('CHANGELOG.md'));

    expect($changelog)->toBeString()
        ->and($changelog)->toContain("## {$version} (")
        ->and($changelog)->toContain('## 0.1.0 (')
        ->and($changelog)->toContain('## 0.1.9 (');
});
