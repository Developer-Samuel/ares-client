<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Infrastructure\Console;

use DeveloperSamuel\AresClient\Infrastructure\Console\Enum\ConsoleColor;

final class HelpCommand
{
    /**
     * @return string
    */
    public static function output(): string
    {
        $green  = ConsoleColor::GREEN->value;
        $yellow = ConsoleColor::YELLOW->value;
        $reset  = ConsoleColor::RESET->value;

        return <<<HELP
        {$yellow}Usage:{$reset}
        php bin/ares {$green}<ico>{$reset}
        php vendor/bin/ares {$green}<ico>{$reset}

        {$yellow}Arguments:{$reset}
        {$green}<ico>{$reset} Company identification number (8 digits)

        {$yellow}Options:{$reset}
        -h, --help  Show this help message

        {$yellow}Examples:{$reset}
        {$green}php bin/ares 60193336{$reset}
        HELP;
    }
}