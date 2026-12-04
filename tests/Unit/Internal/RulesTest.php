<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Tests\Unit\Internal;

use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Rules::class)]
#[CoversClass(Reason::class)]
final class RulesTest extends TestCase
{
    public function testFailBuildsTheTypeAndReasonMessage(): void
    {
        $exception = Rules::fail('X', Reason::INVALID_FORMAT);

        self::assertSame('X has an invalid format.', $exception->getMessage());
    }
}
