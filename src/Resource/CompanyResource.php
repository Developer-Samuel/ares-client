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

/**
 * @phpstan-type AresData array{
 *     ico: string|null,
 *     dic: string|null,
 *     obchodniJmeno: string|null,
 *     sidlo: AresAddress,
 *     seznamRegistraci: AresRegistration,
 *     adresaDorucovaci?: AresDelivery,
 *     datumVzniku?: string|null,
 *     datumAktualizace?: string|null
 * }
 * @phpstan-type AresAddress array{
 *     kodStatu: string|null,
 *     nazevStatu: string|null,
 *     nazevKraje: string|null,
 *     nazevOkresu: string|null,
 *     nazevObce: string|null,
 *     nazevMestskeCastiObvodu: string|null,
 *     nazevUlice: string|null,
 *     cisloDomovni: int|null,
 *     cisloOrientacni: int|null,
 *     nazevCastiObce: string|null,
 *     psc: int|null,
 *     textovaAdresa: string|null
 * }
 * @phpstan-type AresRegistration array{
 *     stavZdrojeRos: string,
 *     stavZdrojeVr: string,
 *     stavZdrojeRes: string,
 *     stavZdrojeRzp: string,
 *     stavZdrojeNrpzs: string,
 *     stavZdrojeRcns: string,
 *     stavZdrojeSzr: string,
 *     stavZdrojeDph: string,
 *     stavZdrojeSkDph: string,
 *     stavZdrojeSd: string,
 *     stavZdrojeIr: string,
 *     stavZdrojeCeu: string,
 *     stavZdrojeRs: string,
 *     stavZdrojeRed: string,
 *     stavZdrojeMonitor: string
 * }
 * @phpstan-type AresDelivery array{
 *     radekAdresy1: string|null,
 *     radekAdresy2: string|null,
 *     radekAdresy3: string|null
 * }
*/
final class CompanyResource
{
    /**
     * @param AresData $data
     *
     * @return CompanyDto
    */
    public static function toDto(array $data): CompanyDto
    {
        /** @var AresAddress $address */
        $address         = ValueNormalizer::toArray($data['sidlo']);
        
        /** @var AresRegistration  $registration */
        $registration    = ValueNormalizer::toArray($data['seznamRegistraci']);

        /** @var AresDelivery $deliveryAddress */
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
     * @param AresAddress $address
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
     * @param AresAddress $location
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
     * @param AresRegistration $registration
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
     * @param AresDelivery $delivery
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