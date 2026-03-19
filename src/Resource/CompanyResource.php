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
 *     ico: string,
 *     obchodniJmeno: string,
 *     sidlo: AresAddress,
 *     seznamRegistraci: AresRegistration,
 *     dic: string|null,
 *     adresaDorucovaci?: AresDelivery,
 *     datumVzniku?: string|null,
 *     datumAktualizace?: string|null
 * }
 * @phpstan-type AresAddress array{
 *     textovaAdresa: string,
 *     psc: int,
 *     nazevUlice: string,
 *     cisloDomovni: int,
 *     nazevCastiObce: string,
 *     kodStatu: string,
 *     nazevStatu: string,
 *     nazevKraje: string,
 *     nazevOkresu: string,
 *     nazevObce: string,
 *     nazevMestskeCastiObvodu: string,
 *     cisloOrientacni?: int|null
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
        $address = ValueNormalizer::toArray($data['sidlo']);
        
        /** @var AresRegistration  $registration */
        $registration = ValueNormalizer::toArray($data['seznamRegistraci']);

        /** @var AresDelivery $deliveryAddress */
        $deliveryAddress = ValueNormalizer::toArray($data['adresaDorucovaci'] ?? null);

        return new CompanyDto(
            ico:          ValueNormalizer::toString($data['ico']),
            tradeName:    ValueNormalizer::toString($data['obchodniJmeno']),
            address:      self::loadAddress($address),
            location:     self::loadLocation($address),
            registration: self::loadRegistration($registration),
            dic:          ValueNormalizer::toNullableString($data['dic'] ?? null),
            delivery:     self::loadDeliveryAddress($deliveryAddress),
            createdAt:    ValueNormalizer::toDateTimeOrNull($data['datumVzniku'] ?? null),
            updatedAt:    ValueNormalizer::toDateTimeOrNull($data['datumAktualizace'] ?? null)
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
            fullAddress:       ValueNormalizer::toString($address['textovaAdresa']),
            zip:               ValueNormalizer::toString($address['psc']),
            street:            ValueNormalizer::toString($address['nazevUlice']),
            streetNumber:      ValueNormalizer::toInt($address['cisloDomovni']),
            quarter:           ValueNormalizer::toString($address['nazevCastiObce']),
            orientationNumber: ValueNormalizer::toNullableInt($address['cisloOrientacni'] ?? null)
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
            stateCode: ValueNormalizer::toString($location['kodStatu']),
            country:   ValueNormalizer::toString($location['nazevStatu']),
            region:    ValueNormalizer::toString($location['nazevKraje']),
            district:  ValueNormalizer::toString($location['nazevOkresu']),
            village:   ValueNormalizer::toString($location['nazevObce']),
            borough:   ValueNormalizer::toString($location['nazevMestskeCastiObvodu'])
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
            line3: ValueNormalizer::toNullableString($delivery['radekAdresy3'] ?? null)
        );
    }
}