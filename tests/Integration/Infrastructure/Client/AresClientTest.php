<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Tests\Integration\Infrastructure\Client;

use PHPUnit\{
    Framework\Attributes\CoversClass,
    Framework\Attributes\Test,
    Framework\MockObject\MockObject,
    Framework\TestCase
};

use DeveloperSamuel\AresClient\{
    Dto\CompanyDto,
    Enum\RegistrationStatus,
    Infrastructure\Client\AresClient,
    Infrastructure\Client\Contracts\HttpClientContract
};

use DeveloperSamuel\AresClient\Tests\Support\Fixtures\AresResponseFixture;

#[CoversClass(AresClient::class)]
class AresClientTest extends TestCase
{
    private HttpClientContract&MockObject $httpClient;
    private AresClient $client;

    /**
     * @return void
    */
    protected function setUp(): void
    {
        $this->httpClient = $this->createMock(HttpClientContract::class);
        $this->client = new AresClient($this->httpClient);
    }

    // -----------------------------------------------------------------------
    // Method: getCompany()
    // -----------------------------------------------------------------------

    /**
     * @return void
    */
    #[Test]
    public function throwsOnEmptyIco(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $this->client->getCompany('');
    }

    /**
     * @return void
    */
    #[Test]
    public function throwsOnInvalidIco(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $this->client->getCompany('invalid');
    }

    /**
     * @return void
    */
    #[Test]
    public function acceptsIntIco(): void
    {
        $this->mockResponse(AresResponseFixture::valid());

        $company = $this->client->getCompany(60193336);

        $this->assertSame('60193336', $company->ico);
    }

    /**
     * @return void
    */
    #[Test]
    public function padsShortIco(): void
    {
        $this->mockResponse(AresResponseFixture::valid());

        $company = $this->client->getCompany('1569651');

        $this->assertInstanceOf(CompanyDto::class, $company);
    }

    /**
     * Method: fetch()
     * 
     * @return void
    */
    #[Test]
    public function throwsOnNotFound(): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('get')
            ->willThrowException(new \RuntimeException('HTTP 404'));

        $this->expectException(\RuntimeException::class);

        $this->client->getCompany('12345678');
    }

    /**
     * Method: decode()
     * 
     * @return void
    */
    #[Test]
    public function throwsOnInvalidJson(): void
    {
        $this->mockResponse('invalid json');

        $this->expectException(\UnexpectedValueException::class);

        $this->client->getCompany('60193336');
    }

    /**
     * @return void
    */
    #[Test]
    public function returnsCompanyDto(): void
    {
        $company = $this->fetchCompany();

        $this->assertInstanceOf(CompanyDto::class, $company);
        $this->assertSame('60193336', $company->ico);
        $this->assertSame('ČEZ, a. s.', $company->tradeName);
    }

    /**
     * @return void
    */
    #[Test]
    public function companyAddress(): void
    {
        $company = $this->fetchCompany();

        $this->assertSame('Duhová 1444/2, Praha 4', $company->address->fullAddress);
        $this->assertSame('Praha', $company->location->village);
    }

    /**
     * @return void
    */
    #[Test]
    public function companyRegistrationStatus(): void
    {
        $company = $this->fetchCompany();

        $this->assertSame(
            RegistrationStatus::Active,
            $company->registration->statusRos
        );
    }

    /**
     * @return void
    */
    #[Test]
    public function companyDates(): void
    {
        $company = $this->fetchCompany();

        $this->assertInstanceOf(\DateTimeImmutable::class, $company->createdAt);
        $this->assertSame('1992-05-01', $company->createdAt->format('Y-m-d'));
        $this->assertSame('2024-01-01', $company->updatedAt?->format('Y-m-d'));
    }

    /**
     * @return void
    */
    #[Test]
    public function dicIsNullable(): void
    {
        $this->mockResponse(AresResponseFixture::withoutDic());

        $company = $this->client->getCompany('60193336');

        $this->assertNull($company->dic);
    }

    /**
     * @return void
    */
    #[Test]
    public function deliveryAddressIsNullable(): void
    {
        $this->mockResponse(AresResponseFixture::withoutDeliveryAddress());

        $company = $this->client->getCompany('60193336');

        $this->assertNull($company->delivery);
    }

    // -----------------------------------------------------------------------
    // Helpers
    // -----------------------------------------------------------------------

    /**
     * @return CompanyDto
    */
    private function fetchCompany(): CompanyDto
    {
        $this->mockResponse(AresResponseFixture::valid());

        return $this->client->getCompany('60193336');
    }

    /**
     * @param string $response
     *
     * @return void
    */
    private function mockResponse(string $response): void
    {
        $this->httpClient
            ->expects($this->once())
            ->method('get')
            ->willReturn($response);
    }
}