<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Tests\Unit\Peppol;

use MSSTC4PHP\ValueObject\EInvoicing\Exception\InvalidEInvoicingIdentifierException;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use MSSTC4PHP\ValueObject\EInvoicing\Peppol\SchemeCode;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(SchemeCode::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
final class SchemeCodeTest extends TestCase
{
    public function testAPeppolExtensionIsRecognised(): void
    {
        self::assertTrue(SchemeCode::from('9915')->isPeppolExtension());
        self::assertTrue(SchemeCode::from('9900')->isPeppolExtension());
        self::assertFalse(SchemeCode::from('0088')->isPeppolExtension());
        self::assertFalse(SchemeCode::from('1999')->isPeppolExtension());
    }

    public function testAnUnknownCodeIsAccepted(): void
    {
        self::assertSame('0000', (string) SchemeCode::from('0000'));
    }

    public function testSpacesAreDropped(): void
    {
        self::assertSame('0088', (string) SchemeCode::from(' 00 88 '));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'two digits' => ['99'];
        yield 'three digits' => ['991'];
        yield 'five digits' => ['99150'];
        yield 'letter' => ['008A'];
        yield 'trailing newline' => ["0088\n"];
    }

    #[DataProvider('malformed')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidEInvoicingIdentifierException::class);
        $this->expectExceptionMessage('Peppol scheme code has an invalid format.');

        SchemeCode::from($value);
    }
}
