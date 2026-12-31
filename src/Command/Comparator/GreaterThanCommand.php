<?php

declare(strict_types=1);

namespace TypistTech\ComSem\Command\Comparator;

use Composer\Semver\Comparator;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(
    name: 'comparator:greater-than',
    description: 'Compare whether the first version is greater than the second',
    help: <<<HELP
        Normalizes both versions before calling <href=%semver.url%/src/Comparator.php>Composer\Semver\Comparator::greaterThan()</>.

        See <href=%semver.url%/src/Comparator.php>%semver.url%/src/Comparator.php</>
        HELP,
    usages: ['1.25.0 1.24.0'],
)]
final class GreaterThanCommand
{
    use ComparesVersions;

    #[\Override]
    private function compare(string $version1, string $version2): bool
    {
        return Comparator::greaterThan($version1, $version2);
    }
}
