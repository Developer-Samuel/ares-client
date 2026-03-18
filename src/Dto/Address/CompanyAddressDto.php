<?php
 
declare(strict_types=1);
 
namespace DeveloperSamuel\AresClient\Dto\Address;
 
final readonly class CompanyAddressDto
{
    /**
     * @param string $street
     * @param int $streetNumber
     * @param string $zip
     * @param string $quarter
     * @param string $fullAddress
     * @param int|null $orientationNumber
    */
    public function __construct(
        public string $street,
        public int $streetNumber,
        public string $zip,
        public string $quarter,
        public string $fullAddress,
        public ?int $orientationNumber = null
    ) {}
}
 