<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Infrastructure\Console;

use Composer\InstalledVersions;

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
                return 'ARES Client: ' . $version . PHP_EOL;
            }
        }

        return 'ARES Client' . PHP_EOL;
    }
}