<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Infrastructure\Client;

use DeveloperSamuel\AresClient\Infrastructure\Client\Contracts\HttpClientContract;

final class CurlHttpClient implements HttpClientContract
{
    /**
     * @param string $url
     * @param int $timeout
     *
     * @return string
     *
     * @throws \RuntimeException
    */
    public function get(string $url, int $timeout): string
    {
        $context = $this->createContext($timeout);
        $lastError = '';

        set_error_handler(static function (int $code, string $message) use (&$lastError): bool {
            if ($lastError === '') {
                $lastError = $message;
            }
            
            return true;
        }, E_ALL);

        $response = file_get_contents($url, context: $context);

        restore_error_handler();

        if ($response === false) {
            $this->handleError($url, $lastError);
        }

        return $response;
    }

    /**
     * @param int $timeout
     *
     * @return resource
    */
    private function createContext(int $timeout): mixed
    {
        return stream_context_create([
            'http' => [
                'timeout' => $timeout,
                'method'  => 'GET',
                'header'  => 'Accept: application/json',
            ],
        ]);
    }

    /**
     * @param string $url
     * @param string $errorMessage
     *
     * @return never
     *
     * @throws \RuntimeException
    */
    private function handleError(string $url, string $errorMessage = ''): never
    {
        $last = error_get_last();
        $message = $errorMessage !== '' ? $errorMessage : ($last['message'] ?? '');

        if (preg_match('/\b404\b/', $message) === 1) {
            throw new \RuntimeException('HTTP 404: ' . $url);
        }

        throw new \RuntimeException('HTTP request failed: ' . $url);
    }
}