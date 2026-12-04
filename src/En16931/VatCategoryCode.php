<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\En16931;

use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * EN 16931 VAT category code (BT-95, BT-102, BT-118, UNCL 5305): 1 to 2 letters, any case accepted and stored
 * upper-case. Branch F: the list is UN material and is not bundled, and a code delisted since (for example `B`) stays
 * valid for archived invoices; the constants name the nine current codes.
 *
 * @see https://github.com/msstc4php/vo-einvoicing/blob/main/docs/sources/EINVOICING.md "EN 16931 code lists and VATEX"
 */
final class VatCategoryCode extends AbstractStringValueObject
{
    /** The length of the longest stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 2;

    public const string STANDARD_RATE = 'S';

    public const string ZERO_RATED = 'Z';

    public const string EXEMPT = 'E';

    public const string REVERSE_CHARGE = 'AE';

    public const string INTRA_COMMUNITY_SUPPLY = 'K';

    public const string EXPORT_OUTSIDE_EU = 'G';

    public const string OUTSIDE_SCOPE = 'O';

    public const string CANARY_ISLANDS_IGIC = 'L';

    public const string CEUTA_MELILLA_IPSI = 'M';

    private const string TYPE = 'VAT category code';

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '');

        if (\preg_match('/\A[A-Z]{1,2}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
