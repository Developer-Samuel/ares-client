<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Tests\Feature;

use PHPUnit\{
    Framework\Attributes\CoversClass,
    Framework\Attributes\Test,
    Framework\TestCase
};

use DeveloperSamuel\AresClient\{
    Dto\CompanyDto,
    Facade\Company,
    Infrastructure\Client\Contracts\AresClientContract,
    Resource\CompanyResource,
    Runner
};

use DeveloperSamuel\AresClient\Tests\Support\Fixtures\AresResponseFixture;

#[CoversClass(Runner::class)]
class RunnerTest extends TestCase
{
    /**
     * @return void
    */
    protected function setUp(): void
    {
        Company::set(self::makeFakeClient());
    }

    // -----------------------------------------------------------------------
    // Arg: null
    // -----------------------------------------------------------------------

    /**
     * @return void
    */
    #[Test]
    public function handleReturnsOneOnNullArg(): void
    {
        $this->assertSame(1, Runner::handle(null, null));
    }

    // -----------------------------------------------------------------------
    // Arg: --help / -h
    // -----------------------------------------------------------------------

    /**
     * @return void
    */
    #[Test]
    public function handleReturnsZeroOnHelpFlag(): void
    {
        $this->assertSame(0, Runner::handle('--help', null));
    }

    /**
     * @return void
    */
    #[Test]
    public function handleOutputsHelpOnHelpFlag(): void
    {
        $this->expectOutputRegex('/usage|help/i');

        Runner::handle('--help', null);
    }

    /**
     * @return void
    */
    #[Test]
    public function handleReturnsZeroOnShortHelpFlag(): void
    {
        $this->assertSame(0, Runner::handle('-h', null));
    }

    /**
     * @return void
    */
    #[Test]
    public function handleOutputsHelpOnShortHelpFlag(): void
    {
        $this->expectOutputRegex('/usage|help/i');

        Runner::handle('-h', null);
    }

    // -----------------------------------------------------------------------
    // Arg: --version / -v
    // -----------------------------------------------------------------------

    /**
     * @return void
    */
    #[Test]
    public function handleReturnsZeroOnVersionFlag(): void
    {
        $this->assertSame(0, Runner::handle('--version', null));
    }

    /**
     * @return void
    */
    #[Test]
    public function handleOutputsVersionOnVersionFlag(): void
    {
        $this->expectOutputRegex('/ares client/i');

        Runner::handle('--version', null);
    }

    /**
     * @return void
    */
    #[Test]
    public function handleReturnsZeroOnShortVersionFlag(): void
    {
        $this->assertSame(0, Runner::handle('-v', null));
    }

    /**
     * @return void
    */
    #[Test]
    public function handleOutputsVersionOnShortVersionFlag(): void
    {
        $this->expectOutputRegex('/ares client/i');

        Runner::handle('-v', null);
    }

    // -----------------------------------------------------------------------
    // Arg: ICO
    // -----------------------------------------------------------------------

    /**
     * @return void
    */
    #[Test]
    public function handleReturnsZeroOnValidIco(): void
    {
        $this->assertSame(0, Runner::handle('60193336', null));
    }

    /**
     * @return void
    */
    #[Test]
    public function handleReturnsZeroOnValidIcoWithFilter(): void
    {
        $this->assertSame(0, Runner::handle('60193336', '--address'));
    }

    // -----------------------------------------------------------------------
    // Helpers
    // -----------------------------------------------------------------------

    /**
     * @return AresClientContract
    */
    private static function makeFakeClient(): AresClientContract
    {
        $company = CompanyResource::toDto(AresResponseFixture::validArray());

        return new class($company) implements AresClientContract {
            /**
             * @param CompanyDto $company
            */
            public function __construct(
                private readonly CompanyDto $company
            ) {}

            /**
             * @param int|string $ico
             *
             * @return CompanyDto
            */
            public function getCompany(int|string $ico): CompanyDto
            {
                return $this->company;
            }
        };
    }
}