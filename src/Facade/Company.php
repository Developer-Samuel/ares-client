<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Facade;

use DeveloperSamuel\AresClient\{
    Infrastructure\Client\AresClient,
    Infrastructure\Client\Contracts\AresClientContract,
    Dto\CompanyDto
};

final class Company
{
    private static ?AresClientContract $client = null;

    /**
     * @param int|string $ico
     * 
     * @return CompanyDto
    */
    public static function get(int|string $ico): CompanyDto
    {
        return self::resolve()->getCompany($ico);
    }

    /**
     * @param AresClientContract $client
     * 
     * @return void
    */
    public static function set(AresClientContract $client): void
    {
        self::$client = $client;
    }

    /**
     * @return AresClientContract
    */
    private static function resolve(): AresClientContract
    {
        return self::$client ??= new AresClient();
    }
}