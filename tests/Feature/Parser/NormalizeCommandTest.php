<?php

declare(strict_types=1);

it('normalizes a version with a v prefix', function (): void {
    assert_command_result(['parser:normalize', 'v1.2.3'], '1.2.3.0');
});

it('preserves the invalid input in the error message', function (): void {
    assert_command_error(['parser:normalize', '<info>boom</info>'], 'Invalid version string "<info>boom</info>"');
});
