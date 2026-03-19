<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Infrastructure\Client\Contracts;

use DeveloperSamuel\AresClient\Dto\CompanyDto;

interface AresClientContract
{
    /**
     * @param int|string $ico
     * 
     * @return CompanyDto
    */
    public function getCompany(int|string $ico): CompanyDto;
}