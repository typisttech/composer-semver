<?php

declare(strict_types=1);

namespace TypistTech\ComSem;

use Composer\InstalledVersions;
use Symfony\Component\Console\Command\Command;

final readonly class SemverHelp
{
    private string $baseUrl;

    private const array CLASSES = [
        'comparator' => 'Comparator',
        'parser' => 'VersionParser',
        'semver' => 'Semver',
    ];

    public function __construct()
    {
        $ref = (string) InstalledVersions::getPrettyVersion('composer/semver');
        if (str_starts_with($ref, 'dev-')) {
            $ref = substr($ref, 4);
        }
        if (str_ends_with($ref, '-dev')) {
            $ref = substr($ref, 0, -4);
        }
        $ref = $ref === '' ? (string) InstalledVersions::getReference('composer/semver') : $ref;
        $ref = $ref === '' ? 'main' : $ref;

        $this->baseUrl = sprintf('https://github.com/composer/semver/blob/%s', $ref);
    }

    public function format(Command $command): string
    {
        $parts = explode(':', (string) $command->getName(), 2);
        $class = self::CLASSES[$parts[0]] ?? null;
        $action = $parts[1] ?? null;
        if ($class === null || $action === null) {
            return $command->getHelp();
        }

        $method = lcfirst(str_replace('-', '', ucwords($action, '-')));
        $url = "{$this->baseUrl}/src/{$class}.php";
        $link = "<href={$url}>Composer\\Semver\\{$class}::{$method}()</>";

        return str_replace('%method%', $link, $command->getHelp()) . "\n\nSee <href={$url}>{$url}</>";
    }
}
