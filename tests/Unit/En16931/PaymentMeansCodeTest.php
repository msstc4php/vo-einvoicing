<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Tests\Unit\En16931;

use MSSTC4PHP\ValueObject\EInvoicing\En16931\PaymentMeansCode;
use MSSTC4PHP\ValueObject\EInvoicing\Exception\InvalidEInvoicingIdentifierException;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(PaymentMeansCode::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
final class PaymentMeansCodeTest extends TestCase
{
    public function testTheCaseIsUppercased(): void
    {
        $code = PaymentMeansCode::from('zzz');

        self::assertSame('ZZZ', (string) $code);
        self::assertSame('"ZZZ"', \json_encode($code));
    }

    public function testTheConstantEqualsTheParsedValue(): void
    {
        self::assertEquals(
            PaymentMeansCode::from(PaymentMeansCode::SEPA_CREDIT_TRANSFER),
            PaymentMeansCode::from('58'),
        );
    }

    public function testTheConstantsAreDistinct(): void
    {
        $values = [
            PaymentMeansCode::CREDIT_TRANSFER,
            PaymentMeansCode::DEBIT_TRANSFER,
            PaymentMeansCode::BANK_CARD,
            PaymentMeansCode::DIRECT_DEBIT,
            PaymentMeansCode::SEPA_CREDIT_TRANSFER,
            PaymentMeansCode::SEPA_DIRECT_DEBIT,
        ];

        self::assertCount(6, \array_unique($values));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function refused(): iterable
    {
        yield 'four characters' => ['1234'];
        yield 'empty' => [''];
        yield 'symbol' => ['A-1'];
        yield 'accent' => ["\u{E9}"];
    }

    #[DataProvider('refused')]
    public function testMalformedValueIsRefused(string $value): void
    {
        $this->expectException(InvalidEInvoicingIdentifierException::class);
        $this->expectExceptionMessage('payment means code has an invalid format.');

        PaymentMeansCode::from($value);
    }
}
