<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Client\Contracts;

use DeveloperSamuel\AresClient\Dto\CompanyDto;

interface AresClientContract
{
    /**
     * @param string $ico
     * 
     * @return CompanyDto
    */
    public function getCompany(string $ico): CompanyDto;
}