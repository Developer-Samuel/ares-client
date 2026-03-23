<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Infrastructure\Console;

use DeveloperSamuel\AresClient\{
    Dto\Address\CompanyAddressDto,
    Dto\Address\CompanyDeliveryAddressDto,
    Dto\CompanyDto,
    Dto\CompanyLocationDto,
    Dto\CompanyRegistrationDto,
    Facade\Company,
    Infrastructure\Console\Enum\ConsoleColor
};


final class CompanyCommand
{
    private const FILTERS = [
        '--company'      => 'printCompanyWithDates',
        '--address'      => 'printAddress',
        '--delivery'     => 'printDeliveryAddress',
        '--location'     => 'printLocation',
        '--registration' => 'printRegistration'
    ];

    /**
     * @param string $ico
     * @param string|null $filter
     * 
     * @return void
    */
    public static function execute(string $ico, ?string $filter): void
    {
        try {
            $company = Company::get($ico);

            if ($filter !== null) {
                self::executeFilter($company, $filter);
                return;
            }

            self::printCompany($company);
            self::printAddress($company->address);
            self::printLocation($company->location);
            self::printRegistration($company->registration);

            if ($company->delivery !== null) {
                self::printDeliveryAddress($company->delivery);
            }

            self::printDates($company);
        } catch (\LogicException $e) {
            self::error('Logic error', $e);
        } catch (\UnexpectedValueException $e) {
            self::error('Unexpected value', $e);
        } catch (\RuntimeException $e) {
            self::error('Error', $e);
        }
    }

    /**
     * @param CompanyDto $company
     * @param string $filter
     *
     * @return void
    */
    private static function executeFilter(CompanyDto $company, string $filter): void
    {
        $lowerFilter = strtolower($filter);

        self::validateFilter($lowerFilter, $filter, $company);

        match ($lowerFilter) {
            '--company'      => self::printCompanyWithDates($company),
            '--address'      => self::printAddress($company->address),
            '--delivery'     => self::printDelivery($company),
            '--location'     => self::printLocation($company->location),
            '--registration' => self::printRegistration($company->registration),
            default          => null,
        };
    }

    /**
     * @param string $lowerFilter
     * @param string $originalFilter
     * @param CompanyDto $company
     *
     * @return void
    */
    private static function validateFilter(string $lowerFilter, string $originalFilter, CompanyDto $company): void
    {
        if (!array_key_exists($lowerFilter, self::FILTERS)) {
            fwrite(STDERR, ConsoleColor::RED->wrap('Unknown filter: ') . $originalFilter . PHP_EOL);
            exit(1);
        }

        if ($lowerFilter === '--delivery' && $company->delivery === null) {
            fwrite(STDERR, ConsoleColor::RED->wrap('No delivery address available.') . PHP_EOL);
            exit(1);
        }
    }

    /**
     * @param CompanyDto $company
     *
     * @return void
     * 
     * @throws \LogicException
    */
    private static function printDelivery(CompanyDto $company): void
    {
        if ($company->delivery === null) {
            throw new \LogicException('Delivery is null.');
        }

        self::printDeliveryAddress($company->delivery);
    }

    /**
     * @param CompanyDto $company
     *
     * @return void
    */
    private static function printCompanyWithDates(CompanyDto $company): void
    {
        self::printCompany($company);
        self::printDates($company);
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
     * @param CompanyRegistrationDto $registration
     *
     * @return void
    */
    private static function printRegistration(CompanyRegistrationDto $registration): void
    {
        echo PHP_EOL;
        echo ConsoleColor::YELLOW->wrap('Registration') . PHP_EOL;
        self::line('ROS',     $registration->statusRos->value);
        self::line('VR',      $registration->statusVr->value);
        self::line('RES',     $registration->statusRes->value);
        self::line('RZP',     $registration->statusRzp->value);
        self::line('NRPZS',   $registration->statusNrpzs->value);
        self::line('RCNS',    $registration->statusRcns->value);
        self::line('SZR',     $registration->statusSzr->value);
        self::line('DPH',     $registration->statusDph->value);
        self::line('SK DPH',  $registration->statusSkDph->value);
        self::line('SD',      $registration->statusSd->value);
        self::line('IR',      $registration->statusIr->value);
        self::line('CEU',     $registration->statusCeu->value);
        self::line('RS',      $registration->statusRs->value);
        self::line('RED',     $registration->statusRed->value);
        self::line('Monitor', $registration->statusMonitor->value);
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
        $text = $label . ':';
        $length = 20;
        $padded = $text . str_repeat(' ', max(0, $length - mb_strlen($text)));

        echo "  " . $padded . ConsoleColor::GREEN->wrap($value) . PHP_EOL;
    }

    /**
     * @param string $label
     * @param \Throwable $throwable
     *
     * @return never
    */
    private static function error(string $label, \Throwable $throwable): never
    {
        fwrite(STDERR, ConsoleColor::RED->wrap($label . ': ') . $throwable->getMessage() . PHP_EOL);
        exit(1);
    }
}