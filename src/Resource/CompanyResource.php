<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Resource;

use DeveloperSamuel\AresClient\{
    Dto\Address\CompanyAddressDto,
    Dto\Address\CompanyDeliveryAddressDto,
    Dto\CompanyDto,
    Dto\CompanyLocationDto,
    Dto\CompanyRegistrationDto,
    Enum\RegistrationStatus,
    Support\ValueNormalizer
};

final class CompanyResource
{
    /**
     * @param array<string, mixed> $data
     *
     * @return CompanyDto
    */
    public static function toDto(array $data): CompanyDto
    {
        $address         = ValueNormalizer::toArray($data['sidlo'] ?? null);
        $registration    = ValueNormalizer::toArray($data['seznamRegistraci'] ?? null);
        $deliveryAddress = ValueNormalizer::toArray($data['adresaDorucovaci'] ?? null);

        return new CompanyDto(
            ico:          ValueNormalizer::toString($data['ico'] ?? null),
            dic:          ValueNormalizer::toString($data['dic'] ?? null),
            tradeName:    ValueNormalizer::toString($data['obchodniJmeno'] ?? null),
            address:      self::loadAddress($address),
            location:     self::loadLocation($address),
            registration: self::loadRegistration($registration),
            delivery:     self::loadDeliveryAddress($deliveryAddress),
            createdAt:    ValueNormalizer::toDateTimeOrNull($data['datumVzniku'] ?? null),
            updatedAt:    ValueNormalizer::toDateTimeOrNull($data['datumAktualizace'] ?? null),
        );
    }

    /**
     * @param array<string, mixed> $address
     *
     * @return CompanyAddressDto
    */
    private static function loadAddress(array $address): CompanyAddressDto
    {
        return new CompanyAddressDto(
            street:            ValueNormalizer::toString($address['nazevUlice'] ?? null),
            streetNumber:      ValueNormalizer::toInt($address['cisloDomovni'] ?? null),
            zip:               ValueNormalizer::toString($address['psc'] ?? null),
            quarter:           ValueNormalizer::toString($address['nazevCastiObce'] ?? null),
            fullAddress:       ValueNormalizer::toString($address['textovaAdresa'] ?? null),
            orientationNumber: ValueNormalizer::toNullableInt($address['cisloOrientacni'] ?? null),
        );
    }

    /**
     * @param array<string, mixed> $location
     *
     * @return CompanyLocationDto
    */
    private static function loadLocation(array $location): CompanyLocationDto
    {
        return new CompanyLocationDto(
            stateCode: ValueNormalizer::toString($location['kodStatu'] ?? null),
            country:   ValueNormalizer::toString($location['nazevStatu'] ?? null),
            region:    ValueNormalizer::toString($location['nazevKraje'] ?? null),
            district:  ValueNormalizer::toString($location['nazevOkresu'] ?? null),
            village:   ValueNormalizer::toString($location['nazevObce'] ?? null),
            borough:   ValueNormalizer::toString($location['nazevMestskeCastiObvodu'] ?? null),
        );
    }

    /**
     * @param array<string, mixed> $registration
     *
     * @return CompanyRegistrationDto
    */
    private static function loadRegistration(array $registration): CompanyRegistrationDto
    {
        return new CompanyRegistrationDto(
            statusRos:     RegistrationStatus::fromValue($registration['stavZdrojeRos']),
            statusVr:      RegistrationStatus::fromValue($registration['stavZdrojeVr']),
            statusRes:     RegistrationStatus::fromValue($registration['stavZdrojeRes']),
            statusRzp:     RegistrationStatus::fromValue($registration['stavZdrojeRzp']),
            statusNrpzs:   RegistrationStatus::fromValue($registration['stavZdrojeNrpzs']),
            statusRcns:    RegistrationStatus::fromValue($registration['stavZdrojeRcns']),
            statusSzr:     RegistrationStatus::fromValue($registration['stavZdrojeSzr']),
            statusDph:     RegistrationStatus::fromValue($registration['stavZdrojeDph']),
            statusSkDph:   RegistrationStatus::fromValue($registration['stavZdrojeSkDph']),
            statusSd:      RegistrationStatus::fromValue($registration['stavZdrojeSd']),
            statusIr:      RegistrationStatus::fromValue($registration['stavZdrojeIr']),
            statusCeu:     RegistrationStatus::fromValue($registration['stavZdrojeCeu']),
            statusRs:      RegistrationStatus::fromValue($registration['stavZdrojeRs']),
            statusRed:     RegistrationStatus::fromValue($registration['stavZdrojeRed']),
            statusMonitor: RegistrationStatus::fromValue($registration['stavZdrojeMonitor'])
        );
    }

    /**
     * @param array<string, mixed> $delivery
     *
     * @return CompanyDeliveryAddressDto
    */
    private static function loadDeliveryAddress(array $delivery): CompanyDeliveryAddressDto
    {
        return new CompanyDeliveryAddressDto(
            line1: ValueNormalizer::toNullableString($delivery['radekAdresy1'] ?? null),
            line2: ValueNormalizer::toNullableString($delivery['radekAdresy2'] ?? null),
            line3: ValueNormalizer::toNullableString($delivery['radekAdresy3'] ?? null),
        );
    }
}