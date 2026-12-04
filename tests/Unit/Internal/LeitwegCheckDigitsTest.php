<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Tests\Unit\Internal;

use LogicException;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\LeitwegCheckDigits;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(LeitwegCheckDigits::class)]
final class LeitwegCheckDigitsTest extends TestCase
{
    /**
     * @return iterable<string, array{string, string}>
     */
    public static function bodies(): iterable
    {
        yield 'KoSIT example' => ['040110001234512345', '06'];
        yield 'coarse only' => ['991', '35'];
        yield 'no fine address' => ['04011000', '45'];
        yield 'letters' => ['992ABC123', '79'];
    }

    #[DataProvider('bodies')]
    public function testComputeAndIsValidAgree(string $body, string $check): void
    {
        self::assertSame($check, LeitwegCheckDigits::compute($body));
        self::assertTrue(LeitwegCheckDigits::isValid($body . $check));
    }

    public function testAWrongCheckIsReportedInvalid(): void
    {
        self::assertFalse(LeitwegCheckDigits::isValid('04011000123451234507'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformedValues(): iterable
    {
        yield 'empty' => [''];
        yield 'lower case' => ['04a06'];
        yield 'hyphen' => ['04-06'];
        yield 'check not digits' => ['0401AB'];
        yield 'trailing newline' => ["04011000123451234506\n"];
    }

    #[DataProvider('malformedValues')]
    public function testMalformedValueIsInvalid(string $value): void
    {
        self::assertFalse(LeitwegCheckDigits::isValid($value));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformedBodies(): iterable
    {
        yield 'empty' => [''];
        yield 'lower case' => ['04a'];
        yield 'trailing newline' => ["04\n"];
    }

    #[DataProvider('malformedBodies')]
    public function testComputeRejectsAMalformedBody(string $body): void
    {
        $this->expectException(LogicException::class);

        LeitwegCheckDigits::compute($body);
    }
}
