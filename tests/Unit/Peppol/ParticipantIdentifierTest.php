<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Tests\Unit\Peppol;

use MSSTC4PHP\ValueObject\EInvoicing\Exception\InvalidEInvoicingIdentifierException;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Slice;
use MSSTC4PHP\ValueObject\EInvoicing\Peppol\ParticipantIdentifier;
use MSSTC4PHP\ValueObject\EInvoicing\Peppol\SchemeCode;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(ParticipantIdentifier::class)]
#[UsesClass(SchemeCode::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
final class ParticipantIdentifierTest extends TestCase
{
    public function testThePolicyExampleSplitsIntoSchemeAndValue(): void
    {
        $id = ParticipantIdentifier::from('0088:1234567890128');

        self::assertTrue($id->scheme()->equals(SchemeCode::from('0088')));
        self::assertSame('1234567890128', $id->value());
        self::assertSame('0088:1234567890128', (string) $id);
        self::assertSame('"0088:1234567890128"', \json_encode($id));
        self::assertSame('iso6523-actorid-upis::0088:1234567890128', $id->toUri());
    }

    public function testOfEqualsFrom(): void
    {
        self::assertTrue(ParticipantIdentifier::of('0204', '991-1234512345-39')->equals(ParticipantIdentifier::from('0204:991-1234512345-39')));
        self::assertTrue(ParticipantIdentifier::of(SchemeCode::from('0204'), 'abc')->equals(ParticipantIdentifier::from('0204:abc')));
    }

    public function testOfNormalisesLikeFrom(): void
    {
        self::assertSame('0088:abc', (string) ParticipantIdentifier::of(' 0088 ', "abc \t"));
    }

    public function testAnEdgeNulIsRefused(): void
    {
        $this->expectException(InvalidEInvoicingIdentifierException::class);

        ParticipantIdentifier::from("0088:abc\0");
    }

    public function testTheMetaSchemeAndSurroundingWhitespaceAreDropped(): void
    {
        self::assertSame('0088:abc', (string) ParticipantIdentifier::from(" iso6523-actorid-upis::0088:abc\n"));
    }

    public function testTheMetaSchemeIsCaseSensitive(): void
    {
        $this->expectException(InvalidEInvoicingIdentifierException::class);

        ParticipantIdentifier::from('ISO6523-ACTORID-UPIS::0088:abc');
    }

    public function testTheValueCaseIsKeptButEqualityIgnoresIt(): void
    {
        $upper = ParticipantIdentifier::from('0088:ABc');

        self::assertSame('0088:ABc', (string) $upper);
        self::assertTrue($upper->equals(ParticipantIdentifier::from('0088:abc')));
        self::assertTrue(ParticipantIdentifier::from('0088:abc')->equals($upper));
        self::assertFalse($upper->equals(ParticipantIdentifier::from('0010:abc')));
        self::assertFalse($upper->equals(SchemeCode::from('0088')));
    }

    public function testTheValueLengthBoundIs130(): void
    {
        self::assertSame(130, \strlen(ParticipantIdentifier::from('0088:' . \str_repeat('a', 130))->value()));
        self::assertSame('a', ParticipantIdentifier::from('0088:a')->value());
        self::assertSame('._~-', ParticipantIdentifier::from('0088:._~-')->value());
        $this->expectException(InvalidEInvoicingIdentifierException::class);

        ParticipantIdentifier::from('0088:' . \str_repeat('a', 131));
    }

    public function testAnUnknownSchemeIsAccepted(): void
    {
        self::assertSame('0000', (string) ParticipantIdentifier::from('0000:x')->scheme());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'empty value' => ['0088:'];
        yield 'short scheme' => ['088:abc'];
        yield 'long scheme' => ['00888:abc'];
        yield 'slash' => ['0088:a/b'];
        yield 'colon in value' => ['0088:a:b'];
        yield 'space' => ['0088:a b'];
        yield 'no scheme' => ['abc'];
        yield 'prefix only' => ['iso6523-actorid-upis::'];
        yield 'doubled prefix' => ['iso6523-actorid-upis::iso6523-actorid-upis::0088:a'];
        yield 'non ASCII' => ["0088:\u{E9}"];
    }

    #[DataProvider('malformed')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidEInvoicingIdentifierException::class);
        $this->expectExceptionMessage('Peppol participant identifier has an invalid format.');

        ParticipantIdentifier::from($value);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function malformedParts(): iterable
    {
        yield 'bad scheme' => ['88', 'abc'];
        yield 'empty value' => ['0088', ''];
        yield 'edge NUL' => ['0088', "abc\0"];
        yield 'inner space in scheme' => ['00 88', 'abc'];
        yield 'meta scheme in scheme' => ['iso6523-actorid-upis::0088', 'abc'];
        yield 'leading space' => ['0088', ' abc'];
    }

    #[DataProvider('malformedParts')]
    public function testOfRefusesBadParts(string $scheme, string $value): void
    {
        $this->expectException(InvalidEInvoicingIdentifierException::class);

        ParticipantIdentifier::of($scheme, $value);
    }
}
