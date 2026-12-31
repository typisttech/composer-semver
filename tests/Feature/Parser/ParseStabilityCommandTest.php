<?php

declare(strict_types=1);

it('returns the stability', function (string $version, string $expected): void {
    assert_command_result(['parser:parse-stability', $version], $expected);
})->with([
    ['1.0.0',             'stable'],
    ['1.0.0-pl1',         'stable'],
    ['1.0.0-p2',          'stable'],
    ['1.0.0-patch3',      'stable'],
    ['1.0.0-rc1',         'RC'],
    ['1.0.0-RC2+build.3', 'RC'],
    ['1.0.0-beta2',       'beta'],
    ['1.0.0-b2',          'beta'],
    ['1.0.0-alpha',       'alpha'],
    ['1.0.0-a1',          'alpha'],
    ['dev-main',          'dev'],
    ['1.0.x-dev',         'dev'],
    ['1.0.0-beta2-dev',   'dev'],
    ['not-a-version',     'stable'],
]);

it('requires a version', function (): void {
    $tester = run_comsem(['parser:parse-stability']);

    $tester->assertCommandFailed();
    expect($tester->getDisplay())->toBeEmpty();
    expect($tester->getErrorOutput())->toContain('version');
});
