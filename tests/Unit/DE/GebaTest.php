<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Tests\Unit\DE;

use MSSTC4PHP\ValueObject\EInvoicing\DE\Geba;
use MSSTC4PHP\ValueObject\EInvoicing\Exception\InvalidEInvoicingIdentifierException;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Slice;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Geba::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
final class GebaTest extends TestCase
{
    public function testAllPartsAreDecoded(): void
    {
        $geba = Geba::from('de123456789-12345.abcd1234');

        self::assertSame('DE123456789-12345.ABCD1234', (string) $geba);
        self::assertSame('"DE123456789-12345.ABCD1234"', \json_encode($geba));
        self::assertSame('DE123456789', $geba->wIdNr());
        self::assertSame('12345', $geba->distinguishingMark());
        self::assertSame('ABCD1234', $geba->subAddress());
    }

    public function testTheOptionalPartsAreNullWhenAbsent(): void
    {
        $geba = Geba::from('DE123456789');

        self::assertSame('DE123456789', $geba->wIdNr());
        self::assertNull($geba->distinguishingMark());
        self::assertNull($geba->subAddress());
    }

    public function testTheMarkAloneAndTheSubAddressAlone(): void
    {
        $mark = Geba::from('DE123456789-12345');
        $sub = Geba::from('DE123456789.A');

        self::assertSame('12345', $mark->distinguishingMark());
        self::assertNull($mark->subAddress());
        self::assertNull($sub->distinguishingMark());
        self::assertSame('A', $sub->subAddress());
    }

    public function testTheLongestValueIsAccepted(): void
    {
        self::assertSame(26, \strlen((string) Geba::from('DE123456789-12345.ABCDEFGH')));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function refused(): iterable
    {
        yield 'eight digits' => ['DE12345678'];
        yield 'ten digits' => ['DE1234567890'];
        yield 'short mark' => ['DE123456789-1234'];
        yield 'long mark' => ['DE123456789-123456'];
        yield 'long sub-address' => ['DE123456789.ABCDEFGHI'];
        yield 'empty sub-address' => ['DE123456789.'];
        yield 'other country' => ['AT123456789'];
        yield 'sub-address before mark' => ['DE123456789.A-12345'];
        yield 'underscore in sub-address' => ['DE123456789.A_B'];
        yield 'tilde in sub-address' => ['DE123456789.A~B'];
        yield 'hyphen in sub-address' => ['DE123456789.A-B'];
        yield 'non-ASCII letter in sub-address' => ["DE123456789.\u{E4}"];
        yield 'empty' => [''];
        yield 'trailing newline' => ["DE123456789\n"];
    }

    #[DataProvider('refused')]
    public function testMalformedValueIsRefused(string $value): void
    {
        $this->expectException(InvalidEInvoicingIdentifierException::class);
        $this->expectExceptionMessage('GEBA has an invalid format.');

        Geba::from($value);
    }
}
