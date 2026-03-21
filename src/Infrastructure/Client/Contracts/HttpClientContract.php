<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Infrastructure\Client\Contracts;

interface HttpClientContract
{
    /**
     * @param string $url
     * @param int    $timeout
     *
     * @return string
     *
     * @throws \RuntimeException
    */
    public function get(string $url, int $timeout): string;
}