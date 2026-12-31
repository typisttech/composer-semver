<?php

declare(strict_types=1);

namespace TypistTech\ComSem\Command\Semver;

use Composer\Semver\Semver;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Output\OutputInterface;
use TypistTech\ComSem\Command\ExecToJson;

#[AsCommand(
    name: 'semver:satisfies',
    description: 'Check whether a version satisfies the given constraints',
    help: 'Wraps %method% and returns its boolean result as JSON.',
    usages: ["1.2.3 '^1.0'"],
)]
final class SatisfiesCommand
{
    use ExecToJson;

    public function __invoke(
        OutputInterface $output,
        #[Argument('The version to test.')]
        string $version,
        #[Argument('The Composer constraint string.')]
        string $constraints,
    ): int {
        return $this->exec($output, static fn() => Semver::satisfies($version, $constraints));
    }
}
