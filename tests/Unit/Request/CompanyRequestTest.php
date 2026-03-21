<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Tests\Unit\Request;

use PHPUnit\{
    Framework\Attributes\CoversClass,
    Framework\Attributes\Test,
    Framework\TestCase
};

use DeveloperSamuel\AresClient\Request\CompanyRequest;

#[CoversClass(CompanyRequest::class)]
class CompanyRequestTest extends TestCase
{
    // -----------------------------------------------------------------------
    // Method: make()
    // -----------------------------------------------------------------------

    /**
     * @return void
     */
    #[Test]
    public function makeReturnsInstanceWithStringIco(): void
    {
        $request = CompanyRequest::make('12345678');

        $this->assertInstanceOf(CompanyRequest::class, $request);
        $this->assertSame('12345678', $request->ico);
    }

    /**
     * @return void
     */
    #[Test]
    public function makeReturnsInstanceWithIntIco(): void
    {
        $request = CompanyRequest::make(12345678);

        $this->assertSame('12345678', $request->ico);
    }

    /**
     * @return void
     */
    #[Test]
    public function makePadsIcoToEightDigits(): void
    {
        $request = CompanyRequest::make('1234');

        $this->assertSame('00001234', $request->ico);
    }

    /**
     * @return void
     */
    #[Test]
    public function makePadsIntIcoToEightDigits(): void
    {
        $request = CompanyRequest::make(1234);

        $this->assertSame('00001234', $request->ico);
    }

    /**
     * @return void
     */
    #[Test]
    public function makeThrowsOnEmptyString(): void
    {
        $this->expectInvalidArgument('IČO cannot be empty.');

        CompanyRequest::make('');
    }

    /**
     * @return void
     */
    #[Test]
    public function makeThrowsOnZero(): void
    {
        $this->expectInvalidArgument('IČO cannot be empty.');

        CompanyRequest::make(0);
    }

    /**
     * @return void
     */
    #[Test]
    public function makeThrowsOnAlphaCharacters(): void
    {
        $this->expectInvalidArgument('Invalid IČO format');

        CompanyRequest::make('abc12345');
    }

    /**
     * @return void
     */
    #[Test]
    public function makeThrowsOnTooLongIco(): void
    {
        $this->expectInvalidArgument('Invalid IČO format');

        CompanyRequest::make('123456789');
    }

    // -----------------------------------------------------------------------
    // Helpers
    // -----------------------------------------------------------------------

    /**
     * @param string $message
     *
     * @return void
     */
    private function expectInvalidArgument(string $message): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage($message);
    }
}