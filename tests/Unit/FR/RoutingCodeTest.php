<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Tests\Unit\FR;

use MSSTC4PHP\ValueObject\EInvoicing\Exception\InvalidEInvoicingIdentifierException;
use MSSTC4PHP\ValueObject\EInvoicing\FR\RoutingCode;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(RoutingCode::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
final class RoutingCodeTest extends TestCase
{
    public function testTheCaseIsKeptAndWhitespaceTrimmed(): void
    {
        $code = RoutingCode::from("  Service-01_A\n");

        self::assertSame('Service-01_A', (string) $code);
        self::assertSame('"Service-01_A"', \json_encode($code));
    }

    public function testTheLimitsAreAccepted(): void
    {
        self::assertSame(100, \strlen((string) RoutingCode::from(\str_repeat('A', 100))));
        self::assertSame('a', (string) RoutingCode::from('a'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function refused(): iterable
    {
        yield 'too long' => [\str_repeat('A', 101)];
        yield 'full stop' => ['A.B'];
        yield 'empty' => [''];
        yield 'inner space' => ['A B'];
        yield 'accent' => ["\u{E9}"];
        yield 'trailing newline after inner' => ["A\nB"];
        yield 'edge NUL' => ["\0ABC\0"];
        yield 'edge vertical tab' => ["ABC\x0B"];
    }

    #[DataProvider('refused')]
    public function testMalformedValueIsRefused(string $value): void
    {
        $this->expectException(InvalidEInvoicingIdentifierException::class);
        $this->expectExceptionMessage('French routing code has an invalid format.');

        RoutingCode::from($value);
    }
}
