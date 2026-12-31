<?php

declare(strict_types=1);

it('shows the Composer method and source URL in plain text help for each ComSem command', function (): void {
    $list = run_comsem(['list']);
    $list->assertCommandIsSuccessful();
    preg_match_all('/^\h*([\w-]+:[\w-]+)\h/m', $list->getDisplay(), $matches);
    expect($matches[1])->not->toBeEmpty();

    foreach ($matches[1] as $command) {
        $tester = run_comsem(['help', $command]);

        $tester->assertCommandIsSuccessful();
        expect($tester->getDisplay())
            ->toMatch('~Composer\\\\Semver\\\\\w+::\w+\(\)~')
            ->toMatch('~^\h*See https://github\.com/composer/semver/blob/[\w./-]+/src/\w+\.php~m');
    }
});
