<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\En16931;

use MSSTC4PHP\ValueObject\EInvoicing\Exception\InvalidEInvoicingIdentifierException;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Slice;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * EN 16931 electronic address (BT-34, BT-49) `<scheme>:<identifier>`, split on the first colon: an EAS scheme (four
 * digits, or two ASCII letters such as `EM` in any case, stored upper-case) and 1 to 254 characters of valid UTF-8
 * without control characters (`\p{Cc}`). Surrounding ASCII white space is trimmed by {@see self::from()}; nothing else
 * is refused (a space, no-break space or zero-width joiner inside is kept). The 254 is this package's storage bound;
 * EN 16931 sets none. Branch F: no EAS table, so an unlisted scheme is accepted.
 *
 * @see https://github.com/msstc4php/vo-einvoicing/blob/main/docs/sources/EINVOICING.md "EN 16931 code lists and VATEX"
 */
final class ElectronicAddress extends AbstractStringValueObject
{
    /** The length in characters (not bytes) of the longest stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 259;

    private const string TYPE = 'electronic address';

    private const string IDENTIFIER_PATTERN = '[^\p{Cc}]{1,254}';

    /**
     * Takes the parts as given, without trimming; {@see self::from()} trims. The scheme is upper-cased.
     *
     * @throws InvalidEInvoicingIdentifierException when the scheme or the identifier is not valid
     */
    public static function of(string $scheme, string $identifier): self
    {
        if (
            \preg_match('/\A(?:[0-9]{4}|[A-Za-z]{2})\z/', $scheme) !== 1
            || \preg_match('/\A' . self::IDENTIFIER_PATTERN . '\z/u', $identifier) !== 1
        ) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return new self(\strtoupper($scheme) . ':' . $identifier);
    }

    /**
     * @return non-empty-string
     */
    public function scheme(): string
    {
        return Slice::of($this->value, 0, \strcspn($this->value, ':'));
    }

    /**
     * @return non-empty-string
     */
    public function identifier(): string
    {
        return Slice::of($this->value, \strlen($this->scheme()) + 1);
    }

    /**
     * True for an ISO 6523 ICD scheme (four digits); false for a two-letter EAS scheme such as `EM`.
     */
    public function isIcdScheme(): bool
    {
        return \ctype_digit($this->scheme());
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::trim($value);

        if (\preg_match('/\A(?:[0-9]{4}|[A-Za-z]{2}):' . self::IDENTIFIER_PATTERN . '\z/u', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return \strtoupper(Slice::of($value, 0, \strcspn($value, ':'))) . Slice::of($value, \strcspn($value, ':'));
    }
}
