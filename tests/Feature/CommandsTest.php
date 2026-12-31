<?php

declare(strict_types=1);

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;
use TypistTech\ComSem\Application;

it('returns the result as JSON', function (string $command, array $arguments, mixed $expected): void {
    $result = new CommandTester(new Application()->get($command))->run($arguments);

    expect($result->statusCode)->toBe(Command::SUCCESS);
    expect($result->getErrorOutput())->toBeEmpty();
    expect($result->getOutput())->json()->toBe(['result' => $expected]);
})->with([
    ['comparator:equal-to', ['1.2.3.0', '1.2.3'], true],
    ['comparator:equal-to', ['v1.2', '1.2.1'], false],
    ['comparator:not-equal-to', ['1.2.3', '9.8.7'], true],
    ['comparator:greater-than', ['9.8.7', '1.2.3'], true],
    ['comparator:greater-than', ['1.2.3', '9.8.7'], false],
    ['comparator:greater-than', ['1.2.3', '1.2.3'], false],
    ['comparator:greater-than-or-equal-to', ['1.2.3', 'v1.2.3'], true],
    ['comparator:less-than', ['1.2.3', '9.8.7'], true],
    ['comparator:less-than-or-equal-to', ['1.2.3', '1.2.3'], true],

    ['parser:parse-stability', ['1.0.0-beta2'], 'beta'],
    ['parser:parse-stability', ['dev-main'], 'dev'],
    ['parser:parse-stability', ['not-a-version'], 'stable'],
    ['parser:normalize', ['v1.2.3'], '1.2.3.0'],
    ['parser:is-valid', ['1.0.0'], true],
    ['parser:is-valid', ['not-a-version'], false],

    ['semver:satisfies', ['v1.2.3', '^1.0'], true],
    ['semver:satisfies', ['2.0.0', '^1.0'], false],
    ['semver:satisfied-by', ['^1.0', 'v1.8', '2.0.0', '1.2'], ['v1.8', '1.2']],
    ['semver:sort', ['v2.0', '1.2', '1.2.0-beta'], ['1.2.0-beta', '1.2', 'v2.0']],
    ['semver:rsort', ['1.2', 'v2.0', '1.2.0-beta'], ['v2.0', '1.2', '1.2.0-beta']],
]);

it('reports invalid input as JSON', function (string $command, array $arguments, string $message): void {
    $result = new CommandTester(new Application()->get($command))->run($arguments);

    expect($result->statusCode)->toBe(Command::FAILURE);
    expect($result->getErrorOutput())->toBeEmpty();
    expect($result->getOutput())
        ->json()
        ->toBe([
            'error' => ['class' => 'UnexpectedValueException', 'message' => $message],
        ]);
})->with([
    ['comparator:equal-to', ['1.0', 'bad'], 'Invalid version string "bad"'],
    ['parser:normalize', ['<info>boom</info>'], 'Invalid version string "<info>boom</info>"'],
    ['semver:sort', ['1.0.0', 'not-a-version'], 'Invalid version string "not-a-version"'],
    ['semver:satisfies', ['1.0.0', 'bad'], 'Could not parse version constraint bad: Invalid version string "bad"'],
]);
