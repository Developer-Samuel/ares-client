<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Infrastructure\Console;

use Composer\InstalledVersions;

use DeveloperSamuel\AresClient\Infrastructure\Console\Enum\ConsoleColor;

final class VersionCommand
{
    /**
     * @return string
    */
    public static function output(): string
    {
        if (class_exists(InstalledVersions::class)) {
            $version = InstalledVersions::getPrettyVersion('developer-samuel/ares-client');
            if ($version !== null) {
                return ConsoleColor::GREEN->wrap('ARES Client')
                    . ' version: '
                    . ConsoleColor::YELLOW->wrap($version)
                    . PHP_EOL;
            }
        }

        return ConsoleColor::GREEN->wrap('ARES Client') . ' version' . PHP_EOL;
    }
}