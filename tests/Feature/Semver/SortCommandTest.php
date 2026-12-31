<?php

declare(strict_types=1);

it('sorts the original version strings in ascending order', function (): void {
    assert_command_result(['semver:sort', 'v2.0', '1.2', '1.2.0-beta'], ['1.2.0-beta', '1.2', 'v2.0']);
});

it('rejects an invalid version', function (): void {
    assert_command_error(['semver:sort', '1.0.0', 'not-a-version'], 'Invalid version string "not-a-version"');
});
