<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\PL;

use DateTimeImmutable;
use MSSTC4PHP\ValueObject\EInvoicing\Exception\InvalidEInvoicingIdentifierException;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\KsefCalendar;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\KsefChecksum;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Slice;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * Polish KSeF number `<NIP>-<YYYYMMDD>-<12 hex>-<CRC-8>` (MF ksef-docs, OpenAPI `KsefNumber`). Spaces are dropped and
 * letters upper-cased. Branch E for the 35-character KSeF 2.0 form: a wrong CRC-8 is refused. The 36-character KSeF 1.0
 * form (a hyphen inside the technical part) is accepted by format only, because no official CRC text exists for it;
 * {@see self::hasValidCheckDigit()} returns null for it. The NIP is not validated here (see vo-organisations `PL\Nip`).
 *
 * @see https://github.com/msstc4php/vo-einvoicing/blob/main/docs/sources/EINVOICING.md "PL numer KSeF"
 */
final class KsefNumber extends AbstractStringValueObject
{
    /** The length of the longest stored value, the KSeF 1.0 form; frozen for 0.x. */
    public const int MAX_LENGTH = 36;

    private const string TYPE = 'KSeF number';

    private const string SHAPE = '/\A([1-9](?:[0-9][1-9]|[1-9][0-9])[0-9]{7})-((?:20[2-9][0-9]|2[1-9][0-9]{2}|[3-9][0-9]{3})(?:0[1-9]|1[0-2])(?:0[1-9]|[12][0-9]|3[01]))-([0-9A-F]{6})(-?)([0-9A-F]{6})-([0-9A-F]{2})\z/';

    /**
     * Builds the 35-character form and computes its CRC-8. The technical part is upper-cased.
     *
     * @param string $date `YYYYMMDD`
     *
     * @throws InvalidEInvoicingIdentifierException when a part is not valid
     */
    public static function fromParts(string $nip, string $date, string $technicalPart): self
    {
        $data = $nip . '-' . $date . '-' . \strtoupper($technicalPart);

        if (\preg_match('/\A[0-9]{10}-[0-9]{8}-[0-9A-F]{12}\z/', $data) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return new self($data . '-' . KsefChecksum::compute($data));
    }

    /**
     * @return non-empty-string the ten digits; checking them is the caller's job
     */
    public function nip(): string
    {
        return Slice::of($this->value, 0, 10);
    }

    /**
     * The printed calendar date at 00:00:00 UTC. It is a Polish calendar date: time and zone carry no meaning.
     */
    public function acceptanceDate(): DateTimeImmutable
    {
        return new DateTimeImmutable(Slice::of($this->value, 11, 8) . 'T00:00:00+00:00');
    }

    /**
     * @return non-empty-string the 12 characters, without the hyphen of the KSeF 1.0 form
     */
    public function technicalPart(): string
    {
        return Slice::of(\strtr(Slice::of($this->value, 20, $this->isLegacyFormat() ? 13 : 12), ['-' => '']), 0);
    }

    /**
     * @return non-empty-string
     */
    public function checksum(): string
    {
        return Slice::of($this->value, -2);
    }

    public function isLegacyFormat(): bool
    {
        return \strlen($this->value) === self::MAX_LENGTH;
    }

    /**
     * True for the 35-character form (a wrong CRC never gets in); null for the KSeF 1.0 form, which has no CRC rule.
     */
    public function hasValidCheckDigit(): ?bool
    {
        return $this->isLegacyFormat() ? null : KsefChecksum::isValid($this->value);
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '');

        if (\preg_match(self::SHAPE, $value, $matches) !== 1 || !KsefCalendar::isDate($matches[2])) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        if ($matches[4] === '' && !KsefChecksum::isValid($value)) {
            throw Rules::fail(self::TYPE, Reason::WRONG_CHECKSUM);
        }

        return $value;
    }
}
