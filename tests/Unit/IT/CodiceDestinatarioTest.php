<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Tests\Unit\IT;

use MSSTC4PHP\ValueObject\EInvoicing\Exception\InvalidEInvoicingIdentifierException;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use MSSTC4PHP\ValueObject\EInvoicing\IT\CodiceDestinatario;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(CodiceDestinatario::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
final class CodiceDestinatarioTest extends TestCase
{
    public function testSixCharactersIsAPublicAdministrationOffice(): void
    {
        $code = CodiceDestinatario::from('ufy9mh');

        self::assertSame('UFY9MH', (string) $code);
        self::assertSame('"UFY9MH"', \json_encode($code));
        self::assertTrue($code->isPublicAdministrationOffice());
        self::assertFalse($code->isNoChannel());
        self::assertFalse($code->isCrossBorder());
    }

    public function testSevenCharactersIsNotAnOffice(): void
    {
        self::assertFalse(CodiceDestinatario::from('ABC1234')->isPublicAdministrationOffice());
    }

    public function testTheNoChannelConstant(): void
    {
        $code = CodiceDestinatario::from(CodiceDestinatario::NO_CHANNEL);

        self::assertTrue($code->isNoChannel());
        self::assertFalse($code->isCrossBorder());
        self::assertFalse($code->isPublicAdministrationOffice());
    }

    public function testTheCrossBorderConstantAcceptedAloneInAnyCase(): void
    {
        $code = CodiceDestinatario::from('xxxxxxx');

        self::assertSame(CodiceDestinatario::CROSS_BORDER, (string) $code);
        self::assertTrue($code->isCrossBorder());
        self::assertFalse($code->isNoChannel());
    }

    public function testSpacesAreDropped(): void
    {
        self::assertSame('ABC1234', (string) CodiceDestinatario::from(' abc 1234 '));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function refused(): iterable
    {
        yield 'five characters' => ['ABC12'];
        yield 'eight characters' => ['ABC12345'];
        yield 'hyphen' => ['ABC-123'];
        yield 'non-ASCII letter' => ["ABC12\u{E9}"];
        yield 'empty' => [''];
        yield 'trailing newline' => ["ABC1234\n"];
    }

    #[DataProvider('refused')]
    public function testMalformedValueIsRefused(string $value): void
    {
        $this->expectException(InvalidEInvoicingIdentifierException::class);
        $this->expectExceptionMessage('codice destinatario has an invalid format.');

        CodiceDestinatario::from($value);
    }
}
