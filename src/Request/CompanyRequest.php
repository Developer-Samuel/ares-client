<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Request;

final readonly class CompanyRequest
{
    /**
     * @param string $ico
    */
    public function __construct(
        public string $ico
    ) {}

    /**
     * @param int|string $ico
     * 
     * @throws \InvalidArgumentException
    */
    public static function make(int|string $ico): self
    {
        if ($ico === '' || $ico === 0) {
            throw new \InvalidArgumentException('IČO cannot be empty.');
        }

        $normalizedIco = str_pad((string) $ico, 8, '0', STR_PAD_LEFT);

        self::validate($normalizedIco);

        return new self($normalizedIco);
    }

    /**
     * @param string $ico
     * 
     * @return void
     * 
     * @throws \InvalidArgumentException
    */
    private static function validate(string $ico): void
    {
        if (!preg_match('/^\d{8}$/', $ico)) {
            throw new \InvalidArgumentException(sprintf("Invalid IČO format: '%s'. Must be exactly 8 digits.", $ico));
        }
    }
}