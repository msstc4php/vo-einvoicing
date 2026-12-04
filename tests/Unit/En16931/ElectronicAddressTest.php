<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Tests\Unit\En16931;

use MSSTC4PHP\ValueObject\EInvoicing\En16931\ElectronicAddress;
use MSSTC4PHP\ValueObject\EInvoicing\Exception\InvalidEInvoicingIdentifierException;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Slice;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(ElectronicAddress::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
final class ElectronicAddressTest extends TestCase
{
    public function testALetterSchemeIsNotAnIcd(): void
    {
        $address = ElectronicAddress::from('EM:invoices@example.com');

        self::assertSame('EM', $address->scheme());
        self::assertSame('invoices@example.com', $address->identifier());
        self::assertFalse($address->isIcdScheme());
    }

    public function testADigitSchemeIsAnIcd(): void
    {
        $address = ElectronicAddress::from('0204:04011000-1234512345-06');

        self::assertTrue($address->isIcdScheme());
        self::assertSame('04011000-1234512345-06', $address->identifier());
        self::assertSame('0204:04011000-1234512345-06', (string) $address);
    }

    public function testTheSecondColonStaysInTheIdentifier(): void
    {
        $address = ElectronicAddress::from('9930:DE:123');

        self::assertSame('9930', $address->scheme());
        self::assertSame('DE:123', $address->identifier());
    }

    public function testOfEqualsFromAndSurroundingWhitespaceIsTrimmed(): void
    {
        self::assertTrue(ElectronicAddress::of('EM', 'a@b.c')->equals(ElectronicAddress::from(" EM:a@b.c\n")));
    }

    public function testTheIdentifierBoundIs254Characters(): void
    {
        self::assertSame(254, \mb_strlen(ElectronicAddress::from('EM:' . \str_repeat("\u{E9}", 254))->identifier()));
        $this->expectException(InvalidEInvoicingIdentifierException::class);

        ElectronicAddress::from('EM:' . \str_repeat('a', 255));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'lower-case scheme' => ['em:x'];
        yield 'empty identifier' => ['0088:'];
        yield 'space' => ['0088:a b'];
        yield 'short scheme' => ['08:x'];
        yield 'three letters' => ['EMA:x'];
        yield 'mixed scheme' => ['E8:x'];
        yield 'no colon' => ['EM'];
        yield 'tab' => ["EM:a\tb"];
        yield 'control' => ["EM:a\x01"];
        yield 'no-break space' => ["EM:a\u{A0}b"];
        yield 'invalid UTF-8' => ["EM:\xFF"];
    }

    #[DataProvider('malformed')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidEInvoicingIdentifierException::class);
        $this->expectExceptionMessage('electronic address has an invalid format.');

        ElectronicAddress::from($value);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function malformedParts(): iterable
    {
        yield 'bad scheme' => ['em', 'x'];
        yield 'empty identifier' => ['EM', ''];
        yield 'space' => ['EM', 'a b'];
        yield 'trailing newline' => ['EM', "a\n"];
        yield 'too long' => ['EM', \str_repeat('a', 255)];
    }

    #[DataProvider('malformedParts')]
    public function testOfRefusesBadParts(string $scheme, string $identifier): void
    {
        $this->expectException(InvalidEInvoicingIdentifierException::class);

        ElectronicAddress::of($scheme, $identifier);
    }
}
