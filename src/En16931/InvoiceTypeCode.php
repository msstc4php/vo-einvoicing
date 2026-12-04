<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\En16931;

use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * EN 16931 invoice type code (BT-3, UNTDID 1001): 1 to 3 digits. Branch F: the list is UN material and is not
 * bundled, so any code of that shape is accepted; the constants name the common ones only.
 *
 * @see https://github.com/msstc4php/vo-einvoicing/blob/main/docs/sources/EINVOICING.md "EN 16931 code lists and VATEX"
 */
final class InvoiceTypeCode extends AbstractStringValueObject
{
    /** The length of the longest stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 3;

    public const string COMMERCIAL_INVOICE = '380';

    public const string CREDIT_NOTE = '381';

    public const string CORRECTED_INVOICE = '384';

    public const string SELF_BILLED_INVOICE = '389';

    public const string PARTIAL_INVOICE = '326';

    private const string TYPE = 'invoice type code';

    public function isCreditNote(): bool
    {
        return $this->value === self::CREDIT_NOTE;
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '');

        if (\preg_match('/\A[0-9]{1,3}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
