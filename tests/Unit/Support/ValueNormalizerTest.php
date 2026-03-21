<?php

declare(strict_types=1);

namespace DeveloperSamuel\AresClient\Tests\Unit\Support;

use PHPUnit\{
    Framework\Attributes\CoversClass,
    Framework\Attributes\Test,
    Framework\TestCase
};

use DeveloperSamuel\AresClient\Support\ValueNormalizer;

#[CoversClass(ValueNormalizer::class)]
class ValueNormalizerTest extends TestCase
{
    // -----------------------------------------------------------------------
    // Method: toInt()
    // -----------------------------------------------------------------------

    /**
     * @return void
    */
    #[Test]
    public function toIntFromInt(): void
    {
        $this->assertSame(5, ValueNormalizer::toInt(5));
    }

    /**
     * @return void
    */
    #[Test]
    public function toIntFromString(): void
    {
        $this->assertSame(5, ValueNormalizer::toInt('5'));
    }

    /**
     * @return void
    */
    #[Test]
    public function toIntReturnsZeroOnNull(): void
    {
        $this->assertSame(0, ValueNormalizer::toInt(null));
    }

    // -----------------------------------------------------------------------
    // Method: toNullableInt()
    // -----------------------------------------------------------------------

    /**
     * @return void
    */
    #[Test]
    public function toNullableIntReturnsNull(): void
    {
        $this->assertNull(ValueNormalizer::toNullableInt(null));
    }

    /**
     * @return void
    */
    #[Test]
    public function toNullableIntReturnsNullOnEmptyString(): void
    {
        $this->assertNull(ValueNormalizer::toNullableInt(''));
    }

    /**
     * @return void
    */
    #[Test]
    public function toNullableIntReturnsInt(): void
    {
        $this->assertSame(5, ValueNormalizer::toNullableInt(5));
    }

    /**
     * @return void
    */
    #[Test]
    public function toNullableIntReturnsNullOnZero(): void
    {
        $this->assertNull(ValueNormalizer::toNullableInt(0));
    }

    // -----------------------------------------------------------------------
    // Method: toString()
    // -----------------------------------------------------------------------

    /**
     * @return void
    */
    #[Test]
    public function toStringReturnsEmptyOnNull(): void
    {
        $this->assertSame('', ValueNormalizer::toString(null));
    }

    /**
     * @return void
    */
    #[Test]
    public function toStringFromInt(): void
    {
        $this->assertSame('5', ValueNormalizer::toString(5));
    }

    /**
     * @return void
    */
    #[Test]
    public function toStringFromFloat(): void
    {
        $this->assertSame('3.14', ValueNormalizer::toString(3.14));
    }

    /**
     * @return void
    */
    #[Test]
    public function toStringReturnsEmptyOnArray(): void
    {
        $this->assertSame('', ValueNormalizer::toString([]));
    }

    /**
     * @return void
    */
    #[Test]
    public function toStringTrimsWhitespace(): void
    {
        $this->assertSame('hello', ValueNormalizer::toString('  hello  '));
    }

    // -----------------------------------------------------------------------
    // Method: toNullableString()
    // -----------------------------------------------------------------------

    /**
     * @return void
    */
    #[Test]
    public function toNullableStringReturnsNullOnNull(): void
    {
        $this->assertNull(ValueNormalizer::toNullableString(null));
    }

    /**
     * @return void
    */
    #[Test]
    public function toNullableStringReturnsNullOnEmpty(): void
    {
        $this->assertNull(ValueNormalizer::toNullableString(''));
    }

    /**
     * @return void
    */
    #[Test]
    public function toNullableStringReturnsString(): void
    {
        $this->assertSame('hello', ValueNormalizer::toNullableString('hello'));
    }

    // -----------------------------------------------------------------------
    // Method: toArray()
    // -----------------------------------------------------------------------

    /**
     * @return void
    */
    #[Test]
    public function toArrayReturnsEmptyOnNonArray(): void
    {
        $this->assertSame([], ValueNormalizer::toArray('not array'));
    }

    /**
     * @return void
    */
    #[Test]
    public function toArrayReturnsArray(): void
    {
        $this->assertSame(
            ['key' => 'value'],
            ValueNormalizer::toArray(['key' => 'value'])
        );
    }

    // -----------------------------------------------------------------------
    // Method: toDateTimeOrNull()
    // -----------------------------------------------------------------------

    /**
     * @return void
    */
    #[Test]
    public function toDatetimeReturnsNullOnNull(): void
    {
        $this->assertNull(ValueNormalizer::toDateTimeOrNull(null));
    }

    /**
     * @return void
    */
    #[Test]
    public function toDatetimeParsesDate(): void
    {
        $dt = ValueNormalizer::toDateTimeOrNull('2024-01-01');

        $this->assertInstanceOf(\DateTimeImmutable::class, $dt);
        $this->assertSame('2024-01-01', $dt->format('Y-m-d'));
    }
}