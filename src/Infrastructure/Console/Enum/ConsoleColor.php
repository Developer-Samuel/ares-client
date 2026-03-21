<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Infrastructure\Console\Enum;

enum ConsoleColor: string
{
    case GREEN  = "\033[32m";
    case YELLOW = "\033[33m";
    case RED    = "\033[31m";
    case RESET  = "\033[0m";

    /**
     * @param string $text
     *
     * @return string
    */
    public function wrap(string $text): string
    {
        return $this->value . $text . self::RESET->value;
    }
}