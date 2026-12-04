<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\En16931;

use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Slice;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\VatexCodes;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * EN 16931 VAT exemption reason code (BT-121, VATEX): `VATEX-`, a two-letter area, `-` and 1 to 55 of upper-case
 * letters, digits, `/`, `.`, `_` and `-`; any case accepted and stored upper-case. Branch F: a code outside the bundled list is
 * accepted, because the list changes every six months; {@see self::isListed()} only reports.
 *
 * @see https://github.com/msstc4php/vo-einvoicing/blob/main/docs/sources/EINVOICING.md "EN 16931 code lists and VATEX"
 */
final class VatExemptionReasonCode extends AbstractStringValueObject
{
    /** A storage bound far above the longest VATEX v9.0 code (22), so a future code is not refused; frozen for 0.x. */
    public const int MAX_LENGTH = 64;

    private const string TYPE = 'VAT exemption reason code';

    /**
     * @return non-empty-string the area, such as `EU` or `FR`
     */
    public function area(): string
    {
        return Slice::of($this->value, 6, 2);
    }

    /**
     * Report only: whether the code is in VATEX v9.0 ({@see VatexCodes::VERSION}); a newer list may hold more.
     */
    public function isListed(): bool
    {
        return VatexCodes::contains($this->value);
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '');

        if (\preg_match('/\AVATEX-[A-Z]{2}-[A-Z0-9\/._-]{1,55}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
