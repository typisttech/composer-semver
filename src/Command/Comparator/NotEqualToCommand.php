<?php

declare(strict_types=1);

namespace TypistTech\ComSem\Command\Comparator;

use Composer\Semver\Comparator;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(
    name: 'comparator:not-equal-to',
    description: 'Compare whether the two versions are different',
    help: <<<HELP
        Normalizes both versions before calling <href=%semver.url%/src/Comparator.php>Composer\Semver\Comparator::notEqualTo()</>.

        See <href=%semver.url%/src/Comparator.php>%semver.url%/src/Comparator.php</>
        HELP,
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
