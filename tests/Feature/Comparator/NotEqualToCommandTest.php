<?php

declare(strict_types=1);

it('checks whether the first version is different from the second', function (
    string $first,
    string $second,
    bool $expected,
): void {
    assert_command_result(['comparator:not-equal-to', $first, $second], $expected);
})->with([
    ['1.2.3',  '9.8.7',   true],
    ['v1.2.3', '1.2.3.0', false],
]);

it('rejects an invalid version', function (): void {
    assert_command_error(['comparator:not-equal-to', '1.0', 'bad'], 'Invalid version string "bad"');
});
