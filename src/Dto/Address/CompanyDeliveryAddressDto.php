<?php
 
declare(strict_types=1);
 
namespace DeveloperSamuel\AresClient\Dto\Address;
 
final readonly class CompanyDeliveryAddressDto
{
    /**
     * @param string|null $line1
     * @param string|null $line2
     * @param string|null $line3
    */
    public function __construct(
        public ?string $line1 = null,
        public ?string $line2 = null,
        public ?string $line3 = null
    ) {}
}
 