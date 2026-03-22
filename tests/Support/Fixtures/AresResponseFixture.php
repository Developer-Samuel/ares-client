<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Tests\Support\Fixtures;

/**
 * @phpstan-import-type AresData from \DeveloperSamuel\AresClient\Resource\CompanyResource
*/
final class AresResponseFixture
{
    /**
     * @return AresData
    */
    public static function validArray(): array
    {
        /** @var AresData $data */
        $data = json_decode(self::valid(), true);

        return $data;
    }
    
    /**
     * @return string
    */
    public static function valid(): string
    {
        return json_encode([
            'ico'              => '60193336',
            'obchodniJmeno'    => 'ČEZ, a. s.',
            'dic'              => 'CZ60193336',
            'sidlo'            => self::validAddress(),
            'seznamRegistraci' => self::validationRegistration(),
            'adresaDorucovaci' => self::validDeliveryAddress(),
            'datumVzniku'      => '1992-05-01',
            'datumAktualizace' => '2024-01-01',
        ]) ?: '';
    }

    /**
     * @return string
    */
    public static function withoutDic(): string
    {
        /** @var array<string, mixed> $data */
        $data = json_decode(self::valid(), true);
        $data['dic'] = null;

        return json_encode($data) ?: '';
    }

    /**
     * @return string
    */
    public static function withoutDeliveryAddress(): string
    {
        /** @var array<string, mixed> $data */
        $data = json_decode(self::valid(), true);
        unset($data['adresaDorucovaci']);

        return json_encode($data) ?: '';
    }

    /**
     * @return array<string, mixed>
    */
    private static function validAddress(): array
    {
        return [
            'textovaAdresa'           => 'Duhová 1444/2, Praha 4',
            'psc'                     => 14000,
            'nazevUlice'              => 'Duhová',
            'cisloDomovni'            => 1444,
            'nazevCastiObce'          => 'Michle',
            'cisloOrientacni'         => 2,
            'kodStatu'                => 'CZ',
            'nazevStatu'              => 'Česká republika',
            'nazevKraje'              => 'Hlavní město Praha',
            'nazevOkresu'             => 'Praha 4',
            'nazevObce'               => 'Praha',
            'nazevMestskeCastiObvodu' => 'Praha 4',
        ];
    }

    /**
     * @return string[]
    */
    private static function validationRegistration(): array
    {
        return [
            'stavZdrojeRos'     => 'AKTIVNI',
            'stavZdrojeVr'      => 'AKTIVNI',
            'stavZdrojeRes'     => 'AKTIVNI',
            'stavZdrojeRzp'     => 'NEEXISTUJICI',
            'stavZdrojeNrpzs'   => 'NEEXISTUJICI',
            'stavZdrojeRcns'    => 'NEEXISTUJICI',
            'stavZdrojeSzr'     => 'NEEXISTUJICI',
            'stavZdrojeDph'     => 'AKTIVNI',
            'stavZdrojeSkDph'   => 'NEEXISTUJICI',
            'stavZdrojeSd'      => 'NEEXISTUJICI',
            'stavZdrojeIr'      => 'NEEXISTUJICI',
            'stavZdrojeCeu'     => 'NEEXISTUJICI',
            'stavZdrojeRs'      => 'NEEXISTUJICI',
            'stavZdrojeRed'     => 'NEEXISTUJICI',
            'stavZdrojeMonitor' => 'NEEXISTUJICI',
        ];
    }

    /**
     * @return string[]
    */
    private static function validDeliveryAddress(): array
    {
        return [
            'radekAdresy1' => 'ČEZ, a. s.',
            'radekAdresy2' => 'Duhová 1444/2',
            'radekAdresy3' => '14000 Praha 4',
        ];
    }
}