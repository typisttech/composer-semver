<?php

declare(strict_types=1);

it('sorts the original version strings in ascending order', function (string $versions, array $expected): void {
    assert_command_result(['semver:sort', ...explode(' ', $versions)], $expected);
})->with([
    'normalized' => ['2.0.0.0 1.2.0.0 1.2.0.0-beta', ['1.2.0.0-beta', '1.2.0.0', '2.0.0.0']],
    'non-normalized' => ['v2.0 1.2 1.2.0-beta', ['1.2.0-beta', '1.2', 'v2.0']],
    'equivalent versions and duplicates' => [
        'v1.2 2.0.0.0 1.2.0.0 1.2 v1.2 1.1',
        ['1.1', 'v1.2', '1.2.0.0', '1.2', 'v1.2', '2.0.0.0'],
    ],
]);

it('rejects an invalid version', function (): void {
    assert_command_error(['semver:sort', '1.0.0', 'not-a-version'], 'Invalid version string "not-a-version"');
});
