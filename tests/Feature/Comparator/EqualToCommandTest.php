<?php

declare(strict_types=1);

it('checks whether the first version is equal to the second', function (
    string $first,
    string $second,
    bool $expected,
): void {
    assert_command_result(['comparator:equal-to', $first, $second], $expected);
})->with([
    ['1.2.3.0', '1.2.3', true],
    ['v1.2',    '1.2.1', false],
]);

it('rejects an invalid version', function (): void {
    assert_command_error(['comparator:equal-to', '1.0', 'bad'], 'Invalid version string "bad"');
});
