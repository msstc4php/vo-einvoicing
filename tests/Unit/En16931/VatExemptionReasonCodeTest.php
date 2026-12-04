<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Tests\Unit\En16931;

use MSSTC4PHP\ValueObject\EInvoicing\En16931\VatExemptionReasonCode;
use MSSTC4PHP\ValueObject\EInvoicing\Exception\InvalidEInvoicingIdentifierException;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Slice;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\VatexCodes;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(VatExemptionReasonCode::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
#[UsesClass(VatexCodes::class)]
final class VatExemptionReasonCodeTest extends TestCase
{
    public function testTheCaseIsUppercasedAndTheAreaRead(): void
    {
        $code = VatExemptionReasonCode::from('vatex-eu-ae');

        self::assertSame('VATEX-EU-AE', (string) $code);
        self::assertSame('"VATEX-EU-AE"', \json_encode($code));
        self::assertSame('EU', $code->area());
        self::assertTrue($code->isListed());
        self::assertSame('FR', VatExemptionReasonCode::from('VATEX-FR-FRANCHISE')->area());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function listed(): iterable
    {
        foreach (['VATEX-EU-IC', 'VATEX-EU-G', 'VATEX-EU-O', 'VATEX-EU-79-C', 'VATEX-FR-FRANCHISE', 'VATEX-ES-IVA23/24'] as $code) {
            yield $code => [$code];
        }
    }

    #[DataProvider('listed')]
    public function testListedCodesAreReported(string $value): void
    {
        self::assertTrue(VatExemptionReasonCode::from($value)->isListed());
    }

    public function testAnUnlistedCodeIsAcceptedAndReportedAsUnlisted(): void
    {
        $code = VatExemptionReasonCode::from('VATEX-EU-NEWCODE');

        self::assertSame('VATEX-EU-NEWCODE', (string) $code);
        self::assertFalse($code->isListed());
    }

    public function testTheLimitsAreAccepted(): void
    {
        self::assertSame(40, \strlen((string) VatExemptionReasonCode::from('VATEX-XX-' . \str_repeat('A', 31))));
        self::assertSame('VATEX-XX-A', (string) VatExemptionReasonCode::from('VATEX-XX-A'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function refused(): iterable
    {
        yield 'no suffix' => ['VATEX-EU-'];
        yield 'wrong prefix' => ['VAT-EU-AE'];
        yield 'one-letter area' => ['VATEX-E-AE'];
        yield 'digit area' => ['VATEX-E1-AE'];
        yield 'too long' => ['VATEX-XX-' . \str_repeat('A', 32)];
        yield 'empty' => [''];
        yield 'symbol' => ['VATEX-EU-A.B'];
    }

    #[DataProvider('refused')]
    public function testMalformedValueIsRefused(string $value): void
    {
        $this->expectException(InvalidEInvoicingIdentifierException::class);
        $this->expectExceptionMessage('VAT exemption reason code has an invalid format.');

        VatExemptionReasonCode::from($value);
    }
}
