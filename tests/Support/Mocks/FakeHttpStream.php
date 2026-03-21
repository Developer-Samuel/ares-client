<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Tests\Support\Mocks;

final class FakeHttpStream
{
    public static string $body = '';
    public static bool $fail = false;
    public static string $message = '';

    /** @var resource */
    public $context;

    private int $position = 0;

    /**
     * @return void
    */
    public static function reset(): void
    {
        self::$body = '';
        self::$fail = false;
        self::$message = '';
    }

    /**
     * @return bool
    */
    public function stream_open(): bool
    {
        if (self::$fail) {
            trigger_error(self::$message, E_USER_WARNING);
            return false;
        }

        return true;
    }

    /**
     * @return string
    */
    public function stream_read(int $count): string
    {
        $chunk = substr(self::$body, $this->position, $count);
        $this->position += strlen($chunk);

        return $chunk;
    }

    /**
     * @return bool
    */
    public function stream_eof(): bool
    {
        return $this->position >= strlen(self::$body);
    }
}