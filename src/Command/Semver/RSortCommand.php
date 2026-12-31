<?php

declare(strict_types=1);

namespace TypistTech\ComSem\Command\Semver;

use Composer\Semver\Semver;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Output\OutputInterface;
use TypistTech\ComSem\Command\ExecToJson;

#[AsCommand(
    name: 'semver:rsort',
    description: 'Sort versions in descending Composer order',
    help: 'Wraps %method% and preserves the original version strings.',
    usages: ['1.0.0-beta 1.0.0 2.0.0'],
)]
final class RSortCommand
{
    use ExecToJson;

    /**
     * @param list<string> $versions
     */
    public function __invoke(OutputInterface $output, #[Argument('The versions to reverse sort.')] array $versions): int
    {
        return $this->exec($output, static fn() => Semver::rsort($versions));
    }
}
