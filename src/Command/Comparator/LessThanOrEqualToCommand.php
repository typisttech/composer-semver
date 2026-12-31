<?php

declare(strict_types=1);

namespace TypistTech\ComSem\Command\Comparator;

use Composer\Semver\Comparator;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(
    name: 'comparator:less-than-or-equal-to',
    description: 'Compare whether the first version is less than or equal to the second',
    help: <<<HELP
        Normalizes both versions before calling <href=%semver.url%/src/Comparator.php>Composer\Semver\Comparator::lessThanOrEqualTo()</>.

        See <href=%semver.url%/src/Comparator.php>%semver.url%/src/Comparator.php</>
        HELP,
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
