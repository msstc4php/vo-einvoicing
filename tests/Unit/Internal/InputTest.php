<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Tests\Unit\Internal;

use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Input::class)]
final class InputTest extends TestCase
{
    public function testCompactDropsSpacesAndTheGivenSeparators(): void
    {
        self::assertSame('992-ABC123-79', Input::compact(' 992-abc 123-79 ', ''));
        self::assertSame('99ABC12379', Input::compact(' 99-abc 123-79 ', '-'));
    }

    public function testCompactKeepsOtherCharactersForTheShapeCheck(): void
    {
        self::assertSame('A_1', Input::compact('A_1', ''));
    }

    public function testCompactDoesNotUppercaseNonAscii(): void
    {
        self::assertSame('ñ', Input::compact('ñ', ''));
    }

    public function testTrimKeepsCaseAndInnerSpaces(): void
    {
        self::assertSame('0088:a B', Input::trim('  0088:a B '));
    }
}
