<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\FR;

use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * French routing code (ICD 0224): 1 to 100 of digits, unaccented Latin letters, `-` and `_` (DGFiP Annexe 7 G1.95,
 * G1.73). Surrounding whitespace is dropped and the case is kept. Branch F: the directory holds no check digit.
 *
 * @see https://github.com/msstc4php/vo-einvoicing/blob/main/docs/sources/EINVOICING.md "FR addressing identifier and routing code"
 */
final class RoutingCode extends AbstractStringValueObject
{
    /** The length of the longest stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 100;

    private const string TYPE = 'French routing code';

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::trim($value);

        if (\preg_match('/\A[0-9A-Za-z_-]{1,100}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
