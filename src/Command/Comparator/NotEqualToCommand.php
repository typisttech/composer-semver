<?php

declare(strict_types=1);

namespace TypistTech\ComSem\Command\Comparator;

use Composer\Semver\Comparator;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(
    name: 'comparator:not-equal-to',
    description: 'Compare whether the two versions are different',
    help: 'Normalizes both versions before calling %method%.',
    usages: ['1.24.0 1.25.0'],
)]
final class NotEqualToCommand
{
    use ComparesVersions;

    #[\Override]
    private function compare(string $version1, string $version2): bool
    {
        return Comparator::notEqualTo($version1, $version2);
    }
}
