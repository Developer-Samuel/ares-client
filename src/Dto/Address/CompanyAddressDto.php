<?php
 
declare(strict_types=1);
 
namespace DeveloperSamuel\AresClient\Dto\Address;
 
final readonly class CompanyAddressDto
{
    /**
     * @param string $fullAddress
     * @param string $zip
     * @param string $street
     * @param int $streetNumber
     * @param string $quarter
     * @param int|null $orientationNumber
    */
    public function __construct(
        public string $fullAddress,
        public string $zip,
        public string $street,
        public int $streetNumber,
        public string $quarter,
        public ?int $orientationNumber = null
    ) {}
}
 