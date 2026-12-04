<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Tests\Unit\FR;

use MSSTC4PHP\ValueObject\EInvoicing\Exception\InvalidEInvoicingIdentifierException;
use MSSTC4PHP\ValueObject\EInvoicing\FR\AddressingIdentifier;
use MSSTC4PHP\ValueObject\EInvoicing\FR\AddressingMesh;
use MSSTC4PHP\ValueObject\EInvoicing\FR\RoutingCode;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Slice;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(AddressingIdentifier::class)]
#[UsesClass(RoutingCode::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
final class AddressingIdentifierTest extends TestCase
{
    public function testASirenAlone(): void
    {
        $id = AddressingIdentifier::from(' 732829320 ');

        self::assertSame(AddressingMesh::Siren, $id->mesh());
        self::assertSame('732829320', (string) $id);
        self::assertSame('"732829320"', \json_encode($id));
        self::assertSame('732829320', $id->siren());
        self::assertNull($id->siret());
        self::assertNull($id->routingCode());
        self::assertNull($id->suffix());
    }

    public function testASiret(): void
    {
        $id = AddressingIdentifier::from('732829320_73282932000074');

        self::assertSame(AddressingMesh::Siret, $id->mesh());
        self::assertSame('73282932000074', $id->siret());
        self::assertNull($id->routingCode());
        self::assertNull($id->suffix());
    }

    public function testARoutingCode(): void
    {
        $id = AddressingIdentifier::from('732829320_73282932000074_SERVICE_A');

        self::assertSame(AddressingMesh::RoutingCode, $id->mesh());
        self::assertSame('73282932000074', $id->siret());
        self::assertEquals(RoutingCode::from('SERVICE_A'), $id->routingCode());
        self::assertNull($id->suffix());
        self::assertSame('732829320_73282932000074_SERVICE_A', (string) $id);
    }

    public function testASuffix(): void
    {
        $id = AddressingIdentifier::from('732829320_Achats.Nord');

        self::assertSame(AddressingMesh::Suffix, $id->mesh());
        self::assertSame('732829320', $id->siren());
        self::assertSame('Achats.Nord', $id->suffix());
        self::assertNull($id->siret());
        self::assertNull($id->routingCode());
    }

    public function testASuffixMayStartWithDigitsThatAreNotASiret(): void
    {
        self::assertSame(AddressingMesh::Suffix, AddressingIdentifier::from('732829320_1234567890123')->mesh());
        self::assertSame(AddressingMesh::Suffix, AddressingIdentifier::from('732829320_732829320000741')->mesh());
        self::assertSame(AddressingMesh::Suffix, AddressingIdentifier::from('732829320_7328293200007x')->mesh());
    }

    public function testAFourteenDigitStartThatIsNotASiretFormIsASuffix(): void
    {
        foreach (
            [
                '732829320_73282932000074.x' => '73282932000074.x',
                '732829320_1234567890123.' => '1234567890123.',
                '732829320_73282932000074_a.b' => '73282932000074_a.b',
                '732829320_73282932000074_' => '73282932000074_',
                '732829320_73282932000074_' . \str_repeat('a', 101) => '73282932000074_' . \str_repeat('a', 101),
            ] as $value => $suffix
        ) {
            $id = AddressingIdentifier::from($value);

            self::assertSame(AddressingMesh::Suffix, $id->mesh());
            self::assertSame($suffix, $id->suffix());
            self::assertNull($id->siret());
        }
    }

    public function testTheLengthLimit(): void
    {
        self::assertSame(130, \strlen((string) AddressingIdentifier::from('732829320_' . \str_repeat('a', 120))));
        self::assertSame(
            125,
            \strlen((string) AddressingIdentifier::from('732829320_73282932000074_' . \str_repeat('a', 100))),
        );
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function refused(): iterable
    {
        yield 'eight digits' => ['73282932'];
        yield 'ten digits' => ['7328293201'];
        yield 'empty suffix' => ['732829320_'];
        yield 'space before separator' => ['732829320 _x'];
        yield 'siret of another siren' => ['732829320_55208131766522'];
        yield 'routing of another siren' => ['732829320_55208131766522_A'];
        yield 'too long' => ['732829320_' . \str_repeat('a', 121)];
        yield 'accent' => ["732829320_\u{E9}"];
        yield 'inner newline' => ["732829320_a\nb"];
        yield 'empty' => [''];
        yield 'letter in siren' => ['73282932A'];
    }

    #[DataProvider('refused')]
    public function testMalformedValueIsRefused(string $value): void
    {
        $this->expectException(InvalidEInvoicingIdentifierException::class);
        $this->expectExceptionMessage('French addressing identifier has an invalid format.');

        AddressingIdentifier::from($value);
    }
}
