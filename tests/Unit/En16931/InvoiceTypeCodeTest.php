<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Tests\Unit\En16931;

use MSSTC4PHP\ValueObject\EInvoicing\En16931\InvoiceTypeCode;
use MSSTC4PHP\ValueObject\EInvoicing\Exception\InvalidEInvoicingIdentifierException;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(InvoiceTypeCode::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
final class InvoiceTypeCodeTest extends TestCase
{
    public function testTheCommonCodeIsStored(): void
    {
        $code = InvoiceTypeCode::from(InvoiceTypeCode::COMMERCIAL_INVOICE);

        self::assertSame('380', (string) $code);
        self::assertSame('"380"', \json_encode($code));
        self::assertFalse($code->isCreditNote());
    }

    public function testOnlyTheCreditNoteIsACreditNote(): void
    {
        self::assertTrue(InvoiceTypeCode::from('381')->isCreditNote());
        self::assertFalse(InvoiceTypeCode::from('384')->isCreditNote());
    }

    public function testAnyThreeDigitCodeIsAccepted(): void
    {
        self::assertSame('999', (string) InvoiceTypeCode::from('999'));
        self::assertSame('7', (string) InvoiceTypeCode::from('7'));
    }

    public function testTheConstantsAreDistinct(): void
    {
        $values = [
            InvoiceTypeCode::COMMERCIAL_INVOICE,
            InvoiceTypeCode::CREDIT_NOTE,
            InvoiceTypeCode::CORRECTED_INVOICE,
            InvoiceTypeCode::SELF_BILLED_INVOICE,
            InvoiceTypeCode::PARTIAL_INVOICE,
        ];

        self::assertCount(5, \array_unique($values));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function refused(): iterable
    {
        yield 'four digits' => ['1000'];
        yield 'letter' => ['38A'];
        yield 'empty' => [''];
        yield 'trailing newline' => ["380\n" . 'x'];
    }

    #[DataProvider('refused')]
    public function testMalformedValueIsRefused(string $value): void
    {
        $this->expectException(InvalidEInvoicingIdentifierException::class);
        $this->expectExceptionMessage('invoice type code has an invalid format.');

        InvoiceTypeCode::from($value);
    }
}
