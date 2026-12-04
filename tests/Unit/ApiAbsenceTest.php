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
use MSSTC4PHP\ValueObject\EInvoicing\FR\AddressingIdentifier;
use MSSTC4PHP\ValueObject\EInvoicing\FR\RoutingCode;
use MSSTC4PHP\ValueObject\EInvoicing\IT\CodiceDestinatario;
use MSSTC4PHP\ValueObject\EInvoicing\Peppol\ParticipantIdentifier;
use MSSTC4PHP\ValueObject\EInvoicing\Peppol\SchemeCode;
use MSSTC4PHP\ValueObject\EInvoicing\PL\KsefNumber;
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
        foreach ([SchemeCode::class, ParticipantIdentifier::class, ElectronicAddress::class] as $class) {
            foreach (['fromParts', 'hasValidCheckDigit', 'masked'] as $method) {
                yield $class . '::' . $method => [$class, $method];
            }
        }

        foreach (['fromParts', 'hasValidCheckDigit'] as $method) {
            yield Geba::class . '::' . $method => [Geba::class, $method];
        }

        foreach (['fromParts', 'hasValidCheckDigit', 'masked'] as $method) {
            yield CodiceDestinatario::class . '::' . $method => [CodiceDestinatario::class, $method];
        }

        yield KsefNumber::class . '::masked' => [KsefNumber::class, 'masked'];

        foreach ([AddressingIdentifier::class, RoutingCode::class] as $class) {
            foreach (['fromParts', 'hasValidCheckDigit', 'masked'] as $method) {
                yield $class . '::' . $method => [$class, $method];
            }
        }

        foreach ([InvoiceTypeCode::class, PaymentMeansCode::class, VatCategoryCode::class] as $class) {
            foreach (['isListed', 'isListedInEn16931'] as $method) {
                yield $class . '::' . $method => [$class, $method];
            }
        }

        $codeClasses = [
            InvoiceTypeCode::class,
            PaymentMeansCode::class,
            VatCategoryCode::class,
            VatExemptionReasonCode::class,
        ];

        foreach ($codeClasses as $class) {
            foreach (['fromParts', 'masked'] as $method) {
                yield $class . '::' . $method => [$class, $method];
            }
        }

        yield VatExemptionReasonCode::class . '::isListedInEn16931' => [
            VatExemptionReasonCode::class,
            'isListedInEn16931',
        ];
        yield LeitwegId::class . '::masked' => [LeitwegId::class, 'masked'];
        yield Geba::class . '::masked' => [Geba::class, 'masked'];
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
