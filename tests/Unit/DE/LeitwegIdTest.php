<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Tests\Unit\DE;

use MSSTC4PHP\ValueObject\EInvoicing\DE\LeitwegId;
use MSSTC4PHP\ValueObject\EInvoicing\Exception\InvalidEInvoicingIdentifierException;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\LeitwegCheckDigits;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Slice;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(LeitwegId::class)]
#[UsesClass(Input::class)]
#[UsesClass(LeitwegCheckDigits::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
final class LeitwegIdTest extends TestCase
{
    public function testTheKositExampleIsDecoded(): void
    {
        $id = LeitwegId::from('04011000-1234512345-06');

        self::assertSame('04011000', $id->coarseAddress());
        self::assertSame('1234512345', $id->fineAddress());
        self::assertSame('06', $id->checkDigits());
        self::assertSame('04', $id->stateCode());
        self::assertTrue($id->hasValidCheckDigits());
        self::assertSame('04011000-1234512345-06', (string) $id);
        self::assertSame('"04011000-1234512345-06"', \json_encode($id));
    }

    public function testFromPartsComputesTheCheck(): void
    {
        self::assertTrue(LeitwegId::fromParts('04011000', '1234512345')->equals(LeitwegId::from('04011000-1234512345-06')));
    }

    public function testFromPartsWithoutFineAddress(): void
    {
        $id = LeitwegId::fromParts('991');

        self::assertSame('991-35', (string) $id);
        self::assertNull($id->fineAddress());
        self::assertSame('991', $id->coarseAddress());
        self::assertSame('99', $id->stateCode());
        self::assertTrue($id->hasValidCheckDigits());
    }

    public function testFromPartsUppercasesTheFineAddress(): void
    {
        self::assertSame('992-ABC123-79', (string) LeitwegId::fromParts('992', 'abc123'));
    }

    public function testFromParseUppercasesAndDropsSpaces(): void
    {
        self::assertSame('992-ABC123-79', (string) LeitwegId::from(' 992-abc 123-79 '));
    }

    public function testAWrongCheckIsAcceptedAndReported(): void
    {
        $id = LeitwegId::from('04011000-1234512345-07');

        self::assertSame('07', $id->checkDigits());
        self::assertFalse($id->hasValidCheckDigits());
    }

    public function testAnUnknownStateCodeIsKept(): void
    {
        self::assertSame('42', LeitwegId::from('42-00')->stateCode());
    }

    public function testTheLongestValueIsAccepted(): void
    {
        $value = '123456789012-' . \str_repeat('A', 30) . '-00';

        self::assertSame(46, \strlen($value));
        self::assertSame($value, (string) LeitwegId::from($value));
        self::assertSame(\str_repeat('A', 30), LeitwegId::from($value)->fineAddress());
    }

    public function testTheShortestValueIsAccepted(): void
    {
        self::assertSame('01-06', (string) LeitwegId::from('01-06'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function refused(): iterable
    {
        yield 'coarse of one digit' => ['1-06'];
        yield 'coarse of 13 digits' => ['1234567890123-06'];
        yield 'fine of 31 characters' => ['01-' . \str_repeat('A', 31) . '-06'];
        yield 'no check' => ['01'];
        yield 'one check digit' => ['01-1'];
        yield 'three check digits' => ['01-123'];
        yield 'letter in coarse' => ['0A-06'];
        yield 'empty fine' => ['01--06'];
        yield 'underscore in fine' => ['01-A_B-06'];
        yield 'empty' => [''];
        yield 'trailing newline' => ["01-06\n"];
    }

    #[DataProvider('refused')]
    public function testMalformedValueIsRefused(string $value): void
    {
        $this->expectException(InvalidEInvoicingIdentifierException::class);
        $this->expectExceptionMessage('Leitweg-ID has an invalid format.');

        LeitwegId::from($value);
    }

    /**
     * @return iterable<string, array{string, string|null}>
     */
    public static function badParts(): iterable
    {
        yield 'coarse of one digit' => ['1', null];
        yield 'coarse of 13 digits' => ['1234567890123', null];
        yield 'letter in coarse' => ['0A', null];
        yield 'empty fine' => ['04', ''];
        yield 'fine of 31 characters' => ['04', \str_repeat('A', 31)];
        yield 'hyphen in fine' => ['04', 'A-B'];
    }

    #[DataProvider('badParts')]
    public function testFromPartsRefusesAMalformedPart(string $coarse, ?string $fine): void
    {
        $this->expectException(InvalidEInvoicingIdentifierException::class);
        $this->expectExceptionMessage('Leitweg-ID has an invalid format.');

        LeitwegId::fromParts($coarse, $fine);
    }

    public function testFromPartsAcceptsTheBounds(): void
    {
        self::assertSame(46, \strlen((string) LeitwegId::fromParts('123456789012', \str_repeat('Z', 30))));
        self::assertSame(5, \strlen((string) LeitwegId::fromParts('01')));
    }
}
