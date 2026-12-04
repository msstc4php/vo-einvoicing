<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Tests\Unit;

use MSSTC4PHP\ValueObject\EInvoicing\DE\Geba;
use MSSTC4PHP\ValueObject\EInvoicing\DE\LeitwegId;
use MSSTC4PHP\ValueObject\EInvoicing\En16931\ElectronicAddress;
use MSSTC4PHP\ValueObject\EInvoicing\En16931\InvoiceTypeCode;
use MSSTC4PHP\ValueObject\EInvoicing\En16931\PaymentMeansCode;
use MSSTC4PHP\ValueObject\EInvoicing\En16931\VatCategoryCode;
use MSSTC4PHP\ValueObject\EInvoicing\En16931\VatExemptionReasonCode;
use MSSTC4PHP\ValueObject\EInvoicing\Exception\InvalidEInvoicingIdentifierException;
use MSSTC4PHP\ValueObject\EInvoicing\FR\AddressingIdentifier;
use MSSTC4PHP\ValueObject\EInvoicing\FR\RoutingCode;
use MSSTC4PHP\ValueObject\EInvoicing\IT\CodiceDestinatario;
use MSSTC4PHP\ValueObject\EInvoicing\Peppol\ParticipantIdentifier;
use MSSTC4PHP\ValueObject\EInvoicing\Peppol\SchemeCode;
use MSSTC4PHP\ValueObject\EInvoicing\PL\KsefNumber;
use MSSTC4PHP\ValueObject\Exception\InvalidValueObjectException;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

/**
 * The contract every e-invoicing value object keeps. Each class adds one row: the class, its longest accepted value
 * and samples it refuses, one per refusal reason it can give.
 */
#[CoversNothing]
final class EInvoicingContractTest extends TestCase
{
    /**
     * @return iterable<string, array{class-string<AbstractStringValueObject>|null, string, list<string>}>
     */
    public static function classes(): iterable
    {
        $rows = self::rows();

        foreach ($rows as $class => [$longest, $refused]) {
            yield $class => [$class, $longest, $refused];
        }

        if ($rows === []) {
            yield 'no e-invoicing class yet' => [null, '', []];
        }
    }

    public function testTheExceptionIsFinalAndExtendsTheVoBaseBase(): void
    {
        $reflection = new ReflectionClass(InvalidEInvoicingIdentifierException::class);

        self::assertTrue($reflection->isFinal());
        self::assertTrue($reflection->isSubclassOf(InvalidValueObjectException::class));
    }

    /**
     * @param class-string<AbstractStringValueObject>|null $class
     * @param list<string> $refused
     */
    #[DataProvider('classes')]
    public function testTheClassIsFinalAndStringBacked(?string $class, string $longest, array $refused): void
    {
        $reflection = new ReflectionClass($this->registered($class));

        self::assertTrue($reflection->isFinal());
        self::assertTrue($reflection->isSubclassOf(AbstractStringValueObject::class));
    }

    /**
     * @param class-string<AbstractStringValueObject>|null $class
     * @param list<string> $refused
     */
    #[DataProvider('classes')]
    public function testMaxLengthIsTheLongestSampleLength(?string $class, string $longest, array $refused): void
    {
        self::assertSame(\mb_strlen($longest), \constant($this->registered($class) . '::MAX_LENGTH'));
    }

    /**
     * @param class-string<AbstractStringValueObject>|null $class
     * @param list<string> $refused
     */
    #[DataProvider('classes')]
    public function testTheValueSurvivesSerialization(?string $class, string $longest, array $refused): void
    {
        $value = $this->registered($class)::from($longest);

        self::assertEquals($value, \unserialize(\serialize($value)));
    }

    /**
     * @param class-string<AbstractStringValueObject>|null $class
     * @param list<string> $refused
     */
    #[DataProvider('classes')]
    public function testTheRefusalCarriesNoPartOfTheInput(?string $class, string $longest, array $refused): void
    {
        $registered = $this->registered($class);

        foreach ($refused as $sample) {
            try {
                $registered::from($sample);
                self::fail('The refused sample was accepted.');
            } catch (InvalidEInvoicingIdentifierException $e) {
                self::assertStringNotContainsString($sample, $e->getMessage());

                for ($i = 0; $i + 3 <= \strlen($sample); $i++) {
                    self::assertStringNotContainsString(\substr($sample, $i, 3), $e->getMessage());
                }
            }
        }
    }

    /**
     * @return array<class-string<AbstractStringValueObject>, array{non-empty-string, list<non-empty-string>}> class => [longest accepted sample, refused samples covering every reason]
     */
    private static function rows(): array
    {
        return [
            SchemeCode::class => ['9915', ['991']],
            ParticipantIdentifier::class => ['0088:' . \str_repeat('A', 130), ['0088:a b']],
            ElectronicAddress::class => ['0088:' . \str_repeat("\u{E9}", 254), ['08:abc']],
            LeitwegId::class => ['123456789012-' . \str_repeat('A', 30) . '-00', ['1-06']],
            Geba::class => ['DE123456789-12345.ABCDEFGH', ['DE12345678']],
            RoutingCode::class => [\str_repeat('A', 100), ['A.B']],
            AddressingIdentifier::class => ['732829320_' . \str_repeat('a', 120), ['73282932']],
            CodiceDestinatario::class => ['ABC1234', ['ABC12']],
            KsefNumber::class => [
                '5265877635-20250826-010000-1AF629-AF',
                ['5265877635-20250826-0100001AF629-AE', '5265877635-20250826-0100001AF629'],
            ],
            InvoiceTypeCode::class => ['380', ['38A']],
            PaymentMeansCode::class => ['ZZZ', ['1234']],
            VatCategoryCode::class => ['AE', ['S1']],
            VatExemptionReasonCode::class => ['VATEX-XX-' . \str_repeat('A', 55), ['X-EU-AE']],
        ];
    }

    /**
     * @param class-string<AbstractStringValueObject>|null $class
     *
     * @return class-string<AbstractStringValueObject>
     */
    private function registered(?string $class): string
    {
        if ($class === null) {
            self::markTestSkipped('No e-invoicing class registered yet.');
        }

        return $class;
    }
}
