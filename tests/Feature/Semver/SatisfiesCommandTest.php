<?php

declare(strict_types=1);

it('checks whether a version satisfies a constraint', function (string $version, bool $expected): void {
    assert_command_result(['semver:satisfies', $version, '^1.0'], $expected);
})->with([
    ['v1.2.3', true],
    ['2.0.0', false],
]);

it('rejects an invalid version', function (): void {
    assert_command_error(['semver:satisfies', 'bad', '^1.0'], 'Invalid version string "bad"');
});

it('rejects an invalid constraint', function (): void {
    assert_command_error(
        ['semver:satisfies', '1.0.0', 'bad'],
        'Could not parse version constraint bad: Invalid version string "bad"',
    );
});
