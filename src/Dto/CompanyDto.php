<?php
 
declare(strict_types=1);
 
namespace DeveloperSamuel\AresClient\Dto;

use DeveloperSamuel\AresClient\{
    Dto\Address\CompanyAddressDto,
    Dto\Address\CompanyDeliveryAddressDto
};

final readonly class CompanyDto
{
    /**
     * @param string $ico
     * @param string $dic
     * @param string $tradeName
     * @param CompanyAddressDto $address
     * @param CompanyLocationDto $location
     * @param CompanyRegistrationDto $registration
     * @param CompanyDeliveryAddressDto|null $delivery
     * @param \DateTimeImmutable|null $createdAt
     * @param \DateTimeImmutable|null $updatedAt
    */
    public function __construct(
        public string $ico,
        public string $dic,
        public string $tradeName,
        public CompanyAddressDto $address,
        public CompanyLocationDto $location,
        public CompanyRegistrationDto $registration,
        public ?CompanyDeliveryAddressDto $delivery = null,
        public ?\DateTimeImmutable $createdAt = null,
        public ?\DateTimeImmutable $updatedAt = null
    ) {}
}
 