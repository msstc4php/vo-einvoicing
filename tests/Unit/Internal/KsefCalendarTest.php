<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Tests\Unit\Internal;

use MSSTC4PHP\ValueObject\EInvoicing\Internal\KsefCalendar;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(KsefCalendar::class)]
final class KsefCalendarTest extends TestCase
{
    /**
     * @return iterable<string, array{string, bool}>
     */
    public static function dates(): iterable
    {
        yield 'ordinary day' => ['20250826', true];
        yield 'leap day' => ['20280229', true];
        yield 'leap day in a common year' => ['20250229', false];
        yield '30 February' => ['20250230', false];
        yield '31 April' => ['20250431', false];
        yield 'garbage' => ['abcdefgh', false];
    }

    #[DataProvider('dates')]
    public function testIsDate(string $value, bool $expected): void
    {
        self::assertSame($expected, KsefCalendar::isDate($value));
    }
}
