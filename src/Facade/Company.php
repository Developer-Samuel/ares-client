<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Facade;

use DeveloperSamuel\AresClient\{
    Dto\Address\CompanyAddressDto,
    Dto\Address\CompanyDeliveryAddressDto,
    Dto\CompanyDto,
    Dto\CompanyLocationDto,
    Dto\CompanyRegistrationDto,
    Infrastructure\Client\AresClient,
    Infrastructure\Client\Contracts\AresClientContract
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
     * @param int|string $ico
     * 
     * @return CompanyAddressDto
    */
    public static function getAddress(int|string $ico): CompanyAddressDto
    {
        return self::get($ico)->address;
    }

    /**
     * @param int|string $ico
     * 
     * @return CompanyDeliveryAddressDto|null
    */
    public static function getDeliveryAddress(int|string $ico): ?CompanyDeliveryAddressDto
    {
        return self::get($ico)->delivery;
    }

    /**
     * @param int|string $ico
     * 
     * @return CompanyLocationDto
    */
    public static function getLocation(int|string $ico): CompanyLocationDto
    {
        return self::get($ico)->location;
    }

    /**
     * @param int|string $ico
     * 
     * @return CompanyRegistrationDto
    */
    public static function getRegistration(int|string $ico): CompanyRegistrationDto
    {
        return self::get($ico)->registration;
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