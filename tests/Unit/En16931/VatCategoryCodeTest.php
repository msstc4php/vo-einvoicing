<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Tests\Unit\En16931;

use MSSTC4PHP\ValueObject\EInvoicing\En16931\VatCategoryCode;
use MSSTC4PHP\ValueObject\EInvoicing\Exception\InvalidEInvoicingIdentifierException;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(VatCategoryCode::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
final class VatCategoryCodeTest extends TestCase
{
    public function testTheCaseIsUppercased(): void
    {
        $code = VatCategoryCode::from('ae');

        self::assertSame('AE', (string) $code);
        self::assertSame('"AE"', \json_encode($code));
        self::assertEquals(VatCategoryCode::from(VatCategoryCode::REVERSE_CHARGE), $code);
    }

    public function testADelistedCodeIsAccepted(): void
    {
        self::assertSame('B', (string) VatCategoryCode::from('B'));
    }

    public function testTheNineConstantsAreDistinct(): void
    {
        $values = [
            VatCategoryCode::STANDARD_RATE,
            VatCategoryCode::ZERO_RATED,
            VatCategoryCode::EXEMPT,
            VatCategoryCode::REVERSE_CHARGE,
            VatCategoryCode::INTRA_COMMUNITY_SUPPLY,
            VatCategoryCode::EXPORT_OUTSIDE_EU,
            VatCategoryCode::OUTSIDE_SCOPE,
            VatCategoryCode::CANARY_ISLANDS_IGIC,
            VatCategoryCode::CEUTA_MELILLA_IPSI,
        ];

        self::assertCount(9, \array_unique($values));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function refused(): iterable
    {
        yield 'letter and digit' => ['S1'];
        yield 'three letters' => ['ABC'];
        yield 'empty' => [''];
        yield 'digit' => ['1'];
    }

    #[DataProvider('refused')]
    public function testMalformedValueIsRefused(string $value): void
    {
        $this->expectException(InvalidEInvoicingIdentifierException::class);
        $this->expectExceptionMessage('VAT category code has an invalid format.');

        VatCategoryCode::from($value);
    }
}
