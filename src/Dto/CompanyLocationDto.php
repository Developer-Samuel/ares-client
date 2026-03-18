<?php
 
declare(strict_types=1);
 
namespace DeveloperSamuel\AresClient\Dto;
 
final readonly class CompanyLocationDto
{
    /**
     * @param string $stateCode
     * @param string $country
     * @param string $region
     * @param string $district
     * @param string $village
     * @param string $borough
    */
    public function __construct(
        public string $stateCode,
        public string $country,
        public string $region,
        public string $district,
        public string $village,
        public string $borough
    ) {}
}
 