<?php

declare(strict_types=1);

it('keeps matching version strings in input order', function (): void {
    assert_command_result(['semver:satisfied-by', '^1.0', 'v1.8', '2.0.0', '1.2'], ['v1.8', '1.2']);
});

it('rejects an invalid version', function (): void {
    assert_command_error(['semver:satisfied-by', '^1.0', '1.2', 'bad'], 'Invalid version string "bad"');
});

it('rejects an invalid constraint', function (): void {
    assert_command_error(
        ['semver:satisfied-by', 'bad', '1.0.0'],
        'Could not parse version constraint bad: Invalid version string "bad"',
    );
});
