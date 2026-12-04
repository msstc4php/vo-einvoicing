<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Tests\Unit\Internal;

use MSSTC4PHP\ValueObject\EInvoicing\En16931\VatExemptionReasonCode;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\VatexCodes;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(VatexCodes::class)]
#[UsesClass(VatExemptionReasonCode::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
final class VatexCodesTest extends TestCase
{
    public function testTheRowCountMatchesTheSource(): void
    {
        self::assertCount(106, VatexCodes::VALUES);
    }

    public function testTheAreaCountsMatchTheSource(): void
    {
        $counts = \array_count_values(\array_map(static fn (string $code): string => \substr($code, 6, 2), $this->codes()));

        self::assertSame(['EU' => 62, 'FR' => 26, 'ES' => 18], $counts);
    }

    public function testEveryValueIsAcceptedAndWithinTheBound(): void
    {
        $longest = 0;

        foreach ($this->codes() as $code) {
            self::assertSame($code, (string) VatExemptionReasonCode::from($code));
            $longest = \max($longest, \mb_strlen($code));
        }

        self::assertSame(22, $longest);
        self::assertTrue(VatexCodes::contains('VATEX-FR-298SEXDECIESA'));
    }

    public function testContainsIsExactAndCaseSensitive(): void
    {
        self::assertTrue(VatexCodes::contains('VATEX-EU-AE'));
        self::assertFalse(VatexCodes::contains('vatex-eu-ae'));
        self::assertFalse(VatexCodes::contains('VATEX-EU-ZZ'));
    }

    /**
     * @return list<string>
     */
    private function codes(): array
    {
        return \array_map(\strval(...), \array_keys(VatexCodes::VALUES));
    }
}
