<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Support;

final class ValueNormalizer
{
    /**
     * @param mixed $value
     * 
     * @return int
    */
    public static function toInt(mixed $value): int
    {
        if (is_int($value)) {
            return $value;
        }

        if (is_string($value) && is_numeric($value)) {
            return (int) $value;
        }

        return 0;
    }

    /**
     * @param mixed $value
     * 
     * @return int|null
    */
    public static function toNullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return self::toInt($value) ?: null;
    }

    /**
     * @param mixed $value
     * 
     * @return string
    */
    public static function toString(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        if (!is_string($value)) {
            return '';
        }

        return trim($value);
    }
    
    /**
     * @param mixed $value
     * 
     * @return string|null
    */
    public static function toNullableString(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $result = self::toString($value);

        return $result === '' ? null : $result;
    }

    /**
     * @param mixed $value
     * 
     * @return array<string, mixed>
    */
    public static function toArray(mixed $value): array
    {
        if (!is_array($value)) {
            return [];
        }

        /** @var array<string, mixed> $value */
        return $value;
    }

    /**
     * @param mixed $value
     * 
     * @return \DateTimeImmutable|null
    */
    public static function toDateTimeOrNull(mixed $value): ?\DateTimeImmutable
    {
        $value = self::toNullableString($value);
        if ($value === null) {
            return null;
        }

        return new \DateTimeImmutable($value);
    }
}