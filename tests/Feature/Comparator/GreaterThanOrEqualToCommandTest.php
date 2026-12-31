<?php

declare(strict_types=1);

it('checks whether the first version is greater than or equal to the second', function (
    string $first,
    string $second,
    bool $expected,
): void {
    assert_command_result(['comparator:greater-than-or-equal-to', $first, $second], $expected);
})->with([
    ['9.8.7', '1.2.3',  true],
    ['1.2.3', 'v1.2.3', true],
    ['1.2.3', '9.8.7',  false],
]);

it('rejects an invalid version', function (): void {
    assert_command_error(['comparator:greater-than-or-equal-to', '1.0', 'bad'], 'Invalid version string "bad"');
});
