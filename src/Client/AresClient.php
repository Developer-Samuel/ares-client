<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Client;

use DeveloperSamuel\AresClient\{
    Client\Contracts\AresClientContract,
    Dto\CompanyDto,
    Resource\CompanyResource
};

/**
 * @phpstan-import-type AresData from CompanyResource
*/
final readonly class AresClient implements AresClientContract
{
    private const API_URL = 'https://ares.gov.cz/ekonomicke-subjekty-v-be/rest/ekonomicke-subjekty/%s';

    /**
     * @param int $timeout
    */
    public function __construct(
        private int $timeout = 10
    ) {}

    /**
     * @param string $ico
     * 
     * @return CompanyDto
     * 
     * @throws \InvalidArgumentException
     * @throws \RuntimeException
     * @throws \UnexpectedValueException
    */
    public function getCompany(string $ico): CompanyDto
    {
        $this->validate($ico);

        $data = $this->fetch($ico);

        return CompanyResource::toDto($data);
    }

    /**
     * @param string $ico
     * 
     * @return void
     * 
     * @throws \InvalidArgumentException
    */
    private function validate(string $ico): void
    {
        if (empty($ico)) {
            throw new \InvalidArgumentException('IČO cannot be empty.');
        }

        if (!preg_match('/^\d{8}$/', $ico)) {
            throw new \InvalidArgumentException("Invalid IČO format: '{$ico}'. Must be exactly 8 digits.");
        }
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
        $url = sprintf(self::API_URL, $ico);

        $context = stream_context_create([
            'http' => [
                'timeout' => $this->timeout,
                'method'  => 'GET',
                'header'  => 'Accept: application/json',
            ],
        ]);

        $response = $this->request($url, $context, $ico);

        return $this->decode($response);
    }

    /**
     * @param string   $url
     * @param resource $context
     * @param string   $ico
     *
     * @return string
     *
     * @throws \RuntimeException
     */
    private function request(string $url, mixed $context, string $ico): string
    {
        $response = file_get_contents($url, context: $context);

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