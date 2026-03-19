<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Infrastructure\Client;

use DeveloperSamuel\AresClient\{
    Infrastructure\Client\Contracts\AresClientContract,
    Dto\CompanyDto,
    Request\CompanyRequest,
    Resource\CompanyResource
};

/**
 * @phpstan-import-type AresData from CompanyResource
*/
final readonly class AresClient implements AresClientContract
{
    /**
     * @param int|string $ico
     * 
     * @return CompanyDto
     * 
     * @throws \InvalidArgumentException
     * @throws \RuntimeException
     * @throws \UnexpectedValueException
    */
    public function getCompany(int|string $ico): CompanyDto
    {
        $request = CompanyRequest::make($ico);
        $data    = $this->fetch($request->ico);

        return CompanyResource::toDto($data);
    }

    /**
     * @param string $ico
     * 
     * @return AresData
     * 
     * @throws \RuntimeException
     * @throws \UnexpectedValueException
    */
    private function fetch(string $ico): array
    {
        $url = $this->resolveUrl($ico);

        $context = stream_context_create([
            'http' => [
                'timeout' => config('api.timeout'),
                'method'  => 'GET',
                'header'  => 'Accept: application/json',
            ],
        ]);

        $response = $this->request($url, $context, $ico);

        return $this->decode($response);
    }

    /**
     * @param string $ico
     * 
     * @return string
     * 
     * @throws \RuntimeException
    */
    private function resolveUrl(string $ico): string
    {
        $baseUrl = config('api.url');
        if (!is_string($baseUrl)) {
            throw new \RuntimeException('Invalid API URL configuration.');
        }

        return $baseUrl . '/' . $ico;
    }

    /**
     * @param string $url
     * @param resource $context
     * @param string $ico
     *
     * @return string
     *
     * @throws \RuntimeException
     */
    private function request(string $url, mixed $context, string $ico): string
    {
        $response = @file_get_contents($url, context: $context);
        if ($response === false) {
            $error = error_get_last();

            if (str_contains($error['message'] ?? '', '404')) {
                throw new \RuntimeException("Company with IČO '{$ico}' not found.");
            }

            throw new \RuntimeException("ARES API request failed for IČO '{$ico}'.");
        }

        return $response;
    }

    /**
     * @param string $response
     *
     * @return AresData
     *
     * @throws \UnexpectedValueException
     */
    private function decode(string $response): array
    {
        $data = json_decode($response, associative: true);
        if (!is_array($data)) {
            throw new \UnexpectedValueException('Invalid response from ARES API.');
        }

        /** @var AresData $data */
        return $data;
    }
}