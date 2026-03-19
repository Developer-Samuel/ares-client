<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Infrastructure\Console;

use DeveloperSamuel\AresClient\Facade\Company;

final class CompanyCommand
{
    /**
     * @param string $ico
     * 
     * @return void
    */
    public static function execute(string $ico): void
    {
        try {
            $company = Company::get($ico);
            print_r($company);
        } catch (\InvalidArgumentException $e) {
            fwrite(STDERR, 'Invalid input: '    . $e->getMessage() . PHP_EOL);
            exit(1);
        } catch (\UnexpectedValueException $e) {
            fwrite(STDERR, 'Unexpected value: ' . $e->getMessage() . PHP_EOL);
            exit(1);
        } catch (\RuntimeException $e) {
            fwrite(STDERR, 'Error: '            . $e->getMessage() . PHP_EOL);
            exit(1);
        }
    }
}