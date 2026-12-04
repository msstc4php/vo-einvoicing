<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Tests\Unit\PL;

use MSSTC4PHP\ValueObject\EInvoicing\Exception\InvalidEInvoicingIdentifierException;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\KsefCalendar;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\KsefChecksum;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Slice;
use MSSTC4PHP\ValueObject\EInvoicing\PL\KsefNumber;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(KsefNumber::class)]
#[UsesClass(Input::class)]
#[UsesClass(KsefCalendar::class)]
#[UsesClass(KsefChecksum::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
final class KsefNumberTest extends TestCase
{
    public function testTheMfExampleIsDecoded(): void
    {
        $number = KsefNumber::from('5265877635-20250826-0100001AF629-AF');

        self::assertSame('5265877635', $number->nip());
        self::assertSame('2025-08-26T00:00:00+00:00', $number->acceptanceDate()->format('c'));
        self::assertSame('0100001AF629', $number->technicalPart());
        self::assertSame('AF', $number->checksum());
        self::assertFalse($number->isLegacyFormat());
        self::assertTrue($number->hasValidCheckDigit());
        self::assertSame('5265877635-20250826-0100001AF629-AF', (string) $number);
        self::assertSame('"5265877635-20250826-0100001AF629-AF"', \json_encode($number));
    }

    public function testTheLegacyFormIsAcceptedWithoutACheck(): void
    {
        $number = KsefNumber::from('5265877635-20250826-010000-1AF629-AF');

        self::assertTrue($number->isLegacyFormat());
        self::assertNull($number->hasValidCheckDigit());
        self::assertSame('0100001AF629', $number->technicalPart());
        self::assertSame('AF', $number->checksum());
        self::assertSame('5265877635-20250826-010000-1AF629-AF', (string) $number);
    }

    public function testTheLegacyFormWithAnyChecksumStaysValid(): void
    {
        self::assertNull(KsefNumber::from('5265877635-20250826-010000-1AF629-00')->hasValidCheckDigit());
    }

    public function testSpacesAreDroppedAndLettersUppercased(): void
    {
        self::assertSame(
            '5265877635-20250826-0100001AF629-AF',
            (string) KsefNumber::from(' 5265877635-20250826-0100001af629-af '),
        );
    }

    public function testFromPartsComputesTheChecksum(): void
    {
        $built = KsefNumber::fromParts('5265877635', '20250826', '0100001af629');

        self::assertTrue($built->equals(KsefNumber::from('5265877635-20250826-0100001AF629-AF')));
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function refused(): iterable
    {
        yield 'NIP starts with 0' => ['0265877635-20250826-0100001AF629-AF', Reason::INVALID_FORMAT];
        yield 'tax office digits 00' => ['5005877635-20250826-0100001AF629-AF', Reason::INVALID_FORMAT];
        yield 'year before 2020' => ['5265877635-20190826-0100001AF629-AF', Reason::INVALID_FORMAT];
        yield 'month 13' => ['5265877635-20251301-0100001AF629-AF', Reason::INVALID_FORMAT];
        yield 'day 30 of February' => ['5265877635-20250230-0100001AF629-AF', Reason::INVALID_FORMAT];
        yield 'day 29 of February in a common year' => ['5265877635-20250229-0100001AF629-AF', Reason::INVALID_FORMAT];
        yield 'non-hex character' => ['5265877635-20250826-0100001AF62G-AF', Reason::INVALID_FORMAT];
        yield 'too short' => ['5265877635-20250826-0100001AF629-A', Reason::INVALID_FORMAT];
        yield 'wrong checksum' => ['5265877635-20250826-0100001AF629-AE', Reason::WRONG_CHECKSUM];
        yield 'trailing newline' => ["5265877635-20250826-0100001AF629-AF\n", Reason::INVALID_FORMAT];
        yield 'empty' => ['', Reason::INVALID_FORMAT];
    }

    #[DataProvider('refused')]
    public function testARefusedValueNamesTheReasonOnly(string $value, string $reason): void
    {
        try {
            KsefNumber::from($value);
            self::fail('The value was accepted.');
        } catch (InvalidEInvoicingIdentifierException $e) {
            self::assertSame('KSeF number ' . $reason . '.', $e->getMessage());
        }
    }

    public function testALeapDayIsAccepted(): void
    {
        $date = KsefNumber::fromParts('5265877635', '20280229', '0100001AF629')->acceptanceDate();

        self::assertSame('2028-02-29', $date->format('Y-m-d'));
    }

    public function testFromPartsRefusesAnInvalidDate(): void
    {
        $this->expectException(InvalidEInvoicingIdentifierException::class);

        KsefNumber::fromParts('5265877635', '20250230', '0100001AF629');
    }

    /**
     * @return iterable<string, array{string, string, string}>
     */
    public static function badParts(): iterable
    {
        yield 'short NIP' => ['526587763', '20250826', '0100001AF629'];
        yield 'short date' => ['5265877635', '2025082', '0100001AF629'];
        yield 'short technical part' => ['5265877635', '20250826', '0100001AF62'];
        yield 'non-hex technical part' => ['5265877635', '20250826', '0100001AF62G'];
        yield 'separator smuggled in' => ['5265877635', '20250826', '010000-1AF62'];
    }

    #[DataProvider('badParts')]
    public function testFromPartsRefusesMalformedParts(string $nip, string $date, string $technicalPart): void
    {
        $this->expectException(InvalidEInvoicingIdentifierException::class);

        KsefNumber::fromParts($nip, $date, $technicalPart);
    }
}
