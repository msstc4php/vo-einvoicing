<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\En16931;

use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * EN 16931 payment means type code (BT-81, UNTDID 4461): 1 to 3 upper-case letters or digits, any case accepted and
 * stored upper-case. Branch F: the list is UN material and is not bundled; the constants name the common codes only.
 *
 * @see https://github.com/msstc4php/vo-einvoicing/blob/main/docs/sources/EINVOICING.md "EN 16931 code lists and VATEX"
 */
final class PaymentMeansCode extends AbstractStringValueObject
{
    /** The length of the longest stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 3;

    public const string CREDIT_TRANSFER = '30';

    public const string DEBIT_TRANSFER = '31';

    public const string BANK_CARD = '48';

    public const string DIRECT_DEBIT = '49';

    public const string SEPA_CREDIT_TRANSFER = '58';

    public const string SEPA_DIRECT_DEBIT = '59';

    private const string TYPE = 'payment means code';

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '');

        if (\preg_match('/\A[0-9A-Z]{1,3}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
