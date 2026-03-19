<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Infrastructure\Console;

final class HelpCommand
{
    /**
     * @return string
    */
    public static function output(): string
    {
        return <<<HELP
        ARES Client - Czech company registry lookup

        Usage:
        php bin/ares <ico>
        php vendor/bin/ares <ico>

        Arguments:
        <ico> Company identification number (8 digits)

        Options:
        -h, --help  Show this help message

        Examples:
        php bin/ares 60193336
        HELP;
    }
}