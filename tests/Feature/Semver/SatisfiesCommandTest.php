<?php

declare(strict_types=1);

it('checks whether a version satisfies a constraint', function (
    string $version,
    string $constraint,
    bool $expected,
): void {
    assert_command_result(['semver:satisfies', $version, $constraint], $expected);
})->with([
    ['v1.2.3',      '^1.0',       true],
    ['2.0.0',       '^1.0',       false],
    ['0.3.0',       '^0.2.3',     false],
    ['1.2.3.0',     '1.2.*',      true],
    ['2.4.0',       '^1 || ^2',   true],
    ['1.2.3-beta1', '>=1.2.3',    true],
    ['2.0.0',       '>=1.0 <2.0', false],
    ['dev-main',    'dev-main',   true],
]);

it('rejects an invalid version or constraint', function (string $version, string $constraint, string $message): void {
    assert_command_error(['semver:satisfies', $version, $constraint], $message);
})->with([
    ['bad',   '^1.0',       'Invalid version string "bad"'],
    ['1.2.*', '*',          'Invalid version string "1.2.*"'],
    ['1.0.0', 'bad',        'Could not parse version constraint bad: Invalid version string "bad"'],
    ['1.0.0', '^',          'Could not parse version constraint ^: Invalid version string "^"'],
    ['1.0.0', '>=1.0 <bad', 'Could not parse version constraint <bad: Invalid version string "bad"'],
]);
