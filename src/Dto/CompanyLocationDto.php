<?php
 
declare(strict_types=1);
 
namespace DeveloperSamuel\AresClient\Dto;
 
final readonly class CompanyLocationDto
{
    /**
     * @param string $stateCode
     * @param string $village
     * @param string $borough
     * @param string $country
     * @param string $region
     * @param string $district
    */
    public function __construct(
        public string $stateCode,
        public string $village,
        public string $borough,
        public string $country,
        public string $region,
        public string $district
    ) {}
}
 