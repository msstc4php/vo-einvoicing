<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Tests\Unit\Internal;

use LogicException;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\KsefChecksum;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Slice;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(KsefChecksum::class)]
#[UsesClass(Slice::class)]
final class KsefChecksumTest extends TestCase
{
    /**
     * @return iterable<string, array{string, string}>
     */
    public static function data(): iterable
    {
        yield 'MF example' => ['5265877635-20250826-0100001AF629', 'AF'];
        yield 'all ones NIP' => ['1111111111-20260201-000000000000', 'E2'];
        yield 'all nines NIP, all F' => ['9999999999-20301231-FFFFFFFFFFFF', '88'];
        yield 'leap day, mixed hex' => ['1234563218-20240229-ABCDEF012345', 'AB'];
        yield 'last character changed' => ['5265877635-20250826-0100001AF62A', 'C0'];
    }

    #[DataProvider('data')]
    public function testComputeAndIsValidAgree(string $data, string $crc): void
    {
        self::assertSame($crc, KsefChecksum::compute($data));
        self::assertTrue(KsefChecksum::isValid($data . '-' . $crc));
    }

    public function testShortDataIsALogicError(): void
    {
        $this->expectException(LogicException::class);

        KsefChecksum::compute('short');
    }

    public function testLongDataIsALogicError(): void
    {
        $this->expectException(LogicException::class);

        KsefChecksum::compute('5265877635-20250826-0100001AF6290');
    }

    public function testAWrongOrMisSizedValueIsInvalid(): void
    {
        self::assertFalse(KsefChecksum::isValid('5265877635-20250826-0100001AF629-AE'));
        self::assertFalse(KsefChecksum::isValid('5265877635-20250826-010000-1AF629-AF'));
        self::assertFalse(KsefChecksum::isValid(''));
    }
}
