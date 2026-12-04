<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Tests\Unit\Internal;

use LogicException;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Slice;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Slice::class)]
final class SliceTest extends TestCase
{
    public function testItReturnsTheRequestedPart(): void
    {
        self::assertSame('b', Slice::of('ab', 1));
        self::assertSame('bc', Slice::of('abcd', 1, 2));
    }

    public function testAnEmptySliceIsALogicError(): void
    {
        $this->expectException(LogicException::class);

        Slice::of('ab', 2);
    }
}
