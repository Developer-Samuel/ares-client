<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Tests\Unit\Infrastructure\Client;

use PHPUnit\{
    Framework\Attributes\CoversClass,
    Framework\Attributes\Test,
    Framework\TestCase
};

use DeveloperSamuel\AresClient\Infrastructure\Client\CurlHttpClient;

use DeveloperSamuel\AresClient\Tests\Support\Mocks\FakeHttpStream;

#[CoversClass(CurlHttpClient::class)]
class CurlHttpClientTest extends TestCase
{
    private const URL = 'http://example.com';
    private const TIMEOUT = 10;

    private CurlHttpClient $client;

    /**
     * @return void
    */
    protected function setUp(): void
    {
        stream_wrapper_unregister('http');
        stream_wrapper_register('http', FakeHttpStream::class);

        $this->client = new CurlHttpClient();
    }

    /**
     * @return void
    */
    protected function tearDown(): void
    {
        stream_wrapper_restore('http');
        FakeHttpStream::reset();
    }

    // -----------------------------------------------------------------------
    // Method: get()
    // -----------------------------------------------------------------------

    /**
     * @return void
    */
    #[Test]
    public function getReturnsResponse(): void
    {
        FakeHttpStream::$body = '{"ico":"60193336"}';

        $response = $this->client->get(self::URL, self::TIMEOUT);

        $this->assertSame('{"ico":"60193336"}', $response);
    }

    /**
     * @return void
    */
    #[Test]
    public function getThrows404Exception(): void
    {
        $this->assertGetThrows('HTTP 404 Not Found', '/HTTP 404/');
    }

    /**
     * @return void
    */
    #[Test]
    public function getThrowsGenericException(): void
    {
        $this->assertGetThrows('Connection refused', '/HTTP request failed/');
    }

    // -----------------------------------------------------------------------
    // Helpers
    // -----------------------------------------------------------------------

    /**
     * @param string $errorMessage
     * @param string $expectedPattern
     *
     * @return void
    */
    private function assertGetThrows(string $errorMessage, string $expectedPattern): void
    {
        $this->mockFailure($errorMessage);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessageMatches($expectedPattern);

        $this->client->get(self::URL, self::TIMEOUT);
    }

    /**
     * @param string $message
     *
     * @return void
    */
    private function mockFailure(string $message): void
    {
        FakeHttpStream::$fail = true;
        FakeHttpStream::$message = $message;
    }
}