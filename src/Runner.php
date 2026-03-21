<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient;

use DeveloperSamuel\AresClient\{
    Infrastructure\Console\CompanyCommand,
    Infrastructure\Console\HelpCommand,
    Infrastructure\Console\VersionCommand
};

final class Runner
{
    /**
     * @param string|null $arg
     * @param string|null $filter
     * 
     * @return int
    */
    public static function handle(?string $arg, ?string $filter): int
    {
        $lowerArg = strtolower($arg ?? '');

        if ($arg === null || $lowerArg === '--help' || $lowerArg === '-h') {
            echo HelpCommand::output();
            return $arg === null ? 1 : 0;
        }

        if ($lowerArg === '--version' || $lowerArg === '-v') {
            echo VersionCommand::output();
            return 0;
        }

        CompanyCommand::execute($arg, $filter);

        return 0;
    }
}