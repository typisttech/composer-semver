<?php

declare(strict_types=1);

it('accepts a valid version', function (): void {
    assert_command_result(['parser:is-valid', '1.0.0'], true);
});

it('returns false for an invalid version', function (): void {
    assert_command_result(['parser:is-valid', 'not-a-version'], false);
});

it('requires a version', function (): void {
    $tester = run_comsem(['parser:is-valid']);

    $tester->assertCommandFailed();
    expect($tester->getDisplay())->toBeEmpty();
    expect($tester->getErrorOutput())->toContain('version');
});
