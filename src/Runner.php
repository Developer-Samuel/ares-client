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
     * @return void
    */
    public static function handle(?string $arg, ?string $filter): void
    {
        $lowerArg = strtolower($arg ?? '');

        if ($arg === null || $lowerArg === '--help' || $lowerArg === '-h') {
            fwrite($arg === null ? STDERR : STDOUT, HelpCommand::output());
            exit($arg === null ? 1 : 0);
        }

        if ($lowerArg === '--version' || $lowerArg === '-v') {
            fwrite(STDOUT, VersionCommand::output());
            exit(0);
        }

        CompanyCommand::execute($arg, $filter);
    }
}