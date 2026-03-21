<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Infrastructure\Client;

use DeveloperSamuel\AresClient\{
    Dto\CompanyDto,
    Infrastructure\Client\Contracts\AresClientContract,
    Infrastructure\Client\Contracts\HttpClientContract,
    Request\CompanyRequest,
    Resource\CompanyResource
};

/**
 * @phpstan-import-type AresData from CompanyResource
*/
final readonly class AresClient implements AresClientContract
{
    /**
     * @param HttpClientContract $httpClient
    */
    public function __construct(
        private HttpClientContract $httpClient = new CurlHttpClient()
    ) {}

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

        $response = $this->httpClient->get(
            $url,
            $this->resolveTimeout()
        );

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
     * @return int
    */
    private function resolveTimeout(): int
    {
        $timeout = config('api.timeout');

        return is_int($timeout) ? $timeout : 10;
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