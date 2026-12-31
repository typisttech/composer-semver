<?php

declare(strict_types=1);

namespace TypistTech\ComSem\Command\Semver;

use Composer\Semver\Semver;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Output\OutputInterface;
use TypistTech\ComSem\Command\ExecToJson;

#[AsCommand(name: 'semver:satisfied-by', description: 'Filter versions by the given constraints', help: <<<HELP
    Wraps <href=%semver.url%/src/Semver.php>Composer\Semver\Semver::satisfiedBy()</>. Matching versions keep their original spelling and order.

    See <href=%semver.url%/src/Semver.php>%semver.url%/src/Semver.php</>
    HELP, usages: ["'^1.0' 1.0.0 1.2.0 2.0.0"])]
final class SatisfiedByCommand
{
    use ExecToJson;

    /**
     * @param list<string> $versions
     */
    public function __invoke(
        OutputInterface $output,
        #[Argument('The Composer constraint string.')]
        string $constraints,
        #[Argument('The versions to filter.')]
        array $versions,
    ): int {
        return $this->exec($output, static fn() => Semver::satisfiedBy($versions, $constraints));
    }
}
