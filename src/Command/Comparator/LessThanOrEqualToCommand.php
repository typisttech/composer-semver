<?php

declare(strict_types=1);

namespace TypistTech\ComSem\Command\Comparator;

use Composer\Semver\Comparator;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(
    name: 'comparator:less-than-or-equal-to',
    description: 'Compare whether the first version is less than or equal to the second',
    help: 'Normalizes both versions before calling %method%.',
    usages: ['1.24.0 1.24.0'],
)]
final class LessThanOrEqualToCommand
{
    use ComparesVersions;

    #[\Override]
    private function compare(string $version1, string $version2): bool
    {
        return Comparator::lessThanOrEqualTo($version1, $version2);
    }
}
