<?php

declare(strict_types=1);

use Symfony\Component\Console\Tester\ApplicationTester;
use TypistTech\ComSem\Application;

/** @param list<string> $input */
function run_comsem(array $input): ApplicationTester
{
    $application = new Application();
    $application->setAutoExit(false);

    $tester = new ApplicationTester($application);
    $tester->run($input, ['interactive' => false, 'capture_stderr_separately' => true]);

    return $tester;
}

/** @param list<string> $input */
function assert_command_result(array $input, mixed $expected): void
{
    $tester = run_comsem($input);

    $tester->assertCommandIsSuccessful();
    expect($tester->getErrorOutput())->toBeEmpty();
    expect($tester->getDisplay())->json()->toBe(['result' => $expected]);
}

/** @param list<string> $input */
function assert_command_error(array $input, string $message): void
{
    $tester = run_comsem($input);

    $tester->assertCommandFailed();
    expect($tester->getErrorOutput())->toBeEmpty();
    expect($tester->getDisplay())
        ->json()
        ->toBe([
            'error' => ['class' => 'UnexpectedValueException', 'message' => $message],
        ]);
}
