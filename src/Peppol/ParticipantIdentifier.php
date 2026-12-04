<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Peppol;

use MSSTC4PHP\ValueObject\Contract\ValueObject;
use MSSTC4PHP\ValueObject\EInvoicing\Exception\InvalidEInvoicingIdentifierException;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Slice;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * Peppol participant identifier `<scheme>:<value>`: a four-digit scheme and 1 to 130 of `[A-Za-z0-9._~-]`. Surrounding
 * whitespace and a leading `iso6523-actorid-upis::` are dropped; the value's case is kept but {@see self::equals()}
 * ignores it (POLICY 2). Branch F: no scheme table, so an unknown, deprecated or removed scheme is accepted.
 *
 * @see https://github.com/msstc4php/vo-einvoicing/blob/main/docs/sources/EINVOICING.md "Peppol participant identifier"
 */
final class ParticipantIdentifier extends AbstractStringValueObject
{
    /** The length of the longest stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 135;

    private const string TYPE = 'Peppol participant identifier';

    private const string META_SCHEME_PREFIX = 'iso6523-actorid-upis::';

    private const string VALUE_PATTERN = '[A-Za-z0-9._~-]{1,130}';

    /**
     * Normalises exactly as {@see self::from()} does: surrounding ASCII white space is trimmed. The scheme is the
     * four digits as given (no inner spaces).
     *
     * @throws InvalidEInvoicingIdentifierException when the scheme or the value is not valid
     */
    public static function of(SchemeCode|string $scheme, string $value): self
    {
        $scheme = $scheme instanceof SchemeCode ? $scheme->value : \ltrim($scheme, " \t\r\n");

        if (\preg_match('/\A[0-9]{4}\z/', $scheme) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return new self($scheme . ':' . $value);
    }

    public function scheme(): SchemeCode
    {
        return SchemeCode::from(Slice::of($this->value, 0, 4));
    }

    /**
     * @return non-empty-string
     */
    public function value(): string
    {
        return Slice::of($this->value, 5);
    }

    /**
     * @return non-empty-string the form with the meta scheme, `iso6523-actorid-upis::0088:1234567890128`
     */
    public function toUri(): string
    {
        return self::META_SCHEME_PREFIX . $this->value;
    }

    #[Override]
    public function equals(ValueObject $other): bool
    {
        return $other instanceof self && \strtolower($other->value) === \strtolower($this->value);
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::trim($value);

        if (\str_starts_with($value, self::META_SCHEME_PREFIX)) {
            $value = \substr($value, \strlen(self::META_SCHEME_PREFIX));
        }

        if (\preg_match('/\A[0-9]{4}:' . self::VALUE_PATTERN . '\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
