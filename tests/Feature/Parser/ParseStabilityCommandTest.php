<?php

declare(strict_types=1);

it('returns the stability', function (string $version, string $expected): void {
    assert_command_result(['parser:parse-stability', $version], $expected);
})->with([
    ['1.0.0-beta2',   'beta'],
    ['dev-main',      'dev'],
    ['not-a-version', 'stable'],
]);

it('requires a version', function (): void {
    $tester = run_comsem(['parser:parse-stability']);

    $tester->assertCommandFailed();
    expect($tester->getDisplay())->toBeEmpty();
    expect($tester->getErrorOutput())->toContain('version');
});
