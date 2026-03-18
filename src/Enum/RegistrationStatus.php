<?php
 
declare(strict_types=1);
 
namespace DeveloperSamuel\AresClient\Enum;
 
enum RegistrationStatus: string
{
    case Active = 'AKTIVNI';
    case Inactive = 'NEEXISTUJICI';

    /**
     * @param mixed $value
     * 
     * @return self
    */
    public static function fromValue(mixed $value): self
    {
        if (!is_string($value) && !is_int($value)) {
            return self::Inactive;
        }

        return self::tryFrom((string) $value) ?? self::Inactive;
    }
}