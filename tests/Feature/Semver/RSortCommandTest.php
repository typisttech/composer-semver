<?php

declare(strict_types=1);

it('sorts the original version strings in descending order', function (): void {
    assert_command_result(['semver:rsort', '1.2', 'v2.0', '1.2.0-beta'], ['v2.0', '1.2', '1.2.0-beta']);
});

it('rejects an invalid version', function (): void {
    assert_command_error(['semver:rsort', '1.0.0', 'bad'], 'Invalid version string "bad"');
});
