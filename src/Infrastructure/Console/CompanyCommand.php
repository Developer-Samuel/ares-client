<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Infrastructure\Console;

use DeveloperSamuel\AresClient\{
    Dto\Address\CompanyAddressDto,
    Dto\Address\CompanyDeliveryAddressDto,
    Dto\CompanyDto,
    Dto\CompanyLocationDto,
    Facade\Company,
    Infrastructure\Console\Enum\ConsoleColor
};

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

            self::printCompany($company);
            self::printAddress($company->address);
            self::printLocation($company->location);

            if ($company->delivery !== null) {
                self::printDeliveryAddress($company->delivery);
            }

            self::printDates($company);
        } catch (\InvalidArgumentException $e) {
            fwrite(STDERR, ConsoleColor::RED->wrap('Invalid input: ') . $e->getMessage() . PHP_EOL);
            exit(1);
        } catch (\UnexpectedValueException $e) {
            fwrite(STDERR, ConsoleColor::RED->wrap('Unexpected value: ') . $e->getMessage() . PHP_EOL);
            exit(1);
        } catch (\RuntimeException $e) {
            fwrite(STDERR, ConsoleColor::RED->wrap('Error: ') . $e->getMessage() . PHP_EOL);
            exit(1);
        }
    }

    /**
     * @param CompanyDto $company
     *
     * @return void
    */
    private static function printCompany(CompanyDto $company): void
    {
        echo PHP_EOL;
        echo ConsoleColor::YELLOW->wrap('Company') . PHP_EOL;
        self::line('IČO',  $company->ico);
        self::line('DIČ',  $company->dic ?? 'N/A');
        self::line('Name', $company->tradeName);
    }

    /**
     * @param CompanyAddressDto $address
     *
     * @return void
    */
    private static function printAddress(CompanyAddressDto $address): void
    {
        echo PHP_EOL;
        echo ConsoleColor::YELLOW->wrap('Address') . PHP_EOL;
        self::line('Full',           $address->fullAddress);
        self::line('Street',         $address->street);
        self::line('Street Number',  (string) $address->streetNumber);
        self::line('ZIP',            $address->zip);
        self::line('Quarter',        $address->quarter);
        self::line('Orientation No', (string) ($address->orientationNumber ?? 'N/A'));
    }

    /**
     * @param CompanyLocationDto $location
     *
     * @return void
    */
    private static function printLocation(CompanyLocationDto $location): void
    {
        echo PHP_EOL;
        echo ConsoleColor::YELLOW->wrap('Location') . PHP_EOL;
        self::line('State Code', $location->stateCode);
        self::line('Country',    $location->country);
        self::line('Region',     $location->region);
        self::line('District',   $location->district);
        self::line('Village',    $location->village);
        self::line('Borough',    $location->borough);
    }

    /**
     * @param CompanyDeliveryAddressDto $delivery
     *
     * @return void
    */
    private static function printDeliveryAddress(CompanyDeliveryAddressDto $delivery): void
    {
        echo PHP_EOL;
        echo ConsoleColor::YELLOW->wrap('Delivery Address') . PHP_EOL;
        self::line('Line 1', $delivery->line1 ?? 'N/A');
        self::line('Line 2', $delivery->line2 ?? 'N/A');
        self::line('Line 3', $delivery->line3 ?? 'N/A');
    }

    /**
     * @param CompanyDto $company
     *
     * @return void
    */
    private static function printDates(CompanyDto $company): void
    {
        echo PHP_EOL;
        echo ConsoleColor::YELLOW->wrap('Dates') . PHP_EOL;
        self::line('Created', $company->createdAt?->format('d.m.Y') ?? 'N/A');
        self::line('Updated', $company->updatedAt?->format('d.m.Y') ?? 'N/A');
        echo PHP_EOL;
    }

    /**
     * @param string $label
     * @param string $value
     *
     * @return void
    */
    private static function line(string $label, string $value): void
    {
        $text   = $label . ':';
        $length = 20;
        $padded = $text . str_repeat(' ', max(0, $length - mb_strlen($text)));

        echo "  " . $padded . ConsoleColor::GREEN->wrap($value) . PHP_EOL;
    }
}