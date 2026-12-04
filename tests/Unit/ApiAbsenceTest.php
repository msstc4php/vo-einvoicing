<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Tests\Unit;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

#[CoversNothing]
final class ApiAbsenceTest extends TestCase
{
    /**
     * @return iterable<string, array{class-string|null, string}>
     */
    public static function absent(): iterable
    {
        yield 'nothing is absent yet' => [null, ''];
    }

    /**
     * @param class-string|null $class
     */
    #[DataProvider('absent')]
    public function testTheMethodIsNotPartOfTheClass(?string $class, string $method): void
    {
        if ($class === null) {
            self::markTestSkipped('No absent method registered yet.');
        }

        self::assertFalse(new ReflectionClass($class)->hasMethod($method));
    }
}
