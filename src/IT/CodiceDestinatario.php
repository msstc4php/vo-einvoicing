<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\IT;

use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * Italian FatturaPA recipient code `[A-Z0-9]{6,7}` (Agenzia delle Entrate, Allegato A v1.9.1; XSD
 * `CodiceDestinatarioType`): 7 characters for the SdI channel code, 6 for a public administration office from the IPA
 * directory. Spaces are dropped and letters upper-cased, a wider accept than the upper-case XSD pattern. Branch F: no
 * check; the `XXXXXXX` / `IdPaese` cross-field rule is not checked.
 *
 * @see https://github.com/msstc4php/vo-einvoicing/blob/main/docs/sources/EINVOICING.md "IT Codice Destinatario"
 */
final class CodiceDestinatario extends AbstractStringValueObject
{
    /** The length of the longest stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 7;

    /** The SdI delivers by PEC or to the reserved area. */
    public const string NO_CHANNEL = '0000000';

    /** The recipient is not established in Italy. */
    public const string CROSS_BORDER = 'XXXXXXX';

    private const string TYPE = 'codice destinatario';

    public function isPublicAdministrationOffice(): bool
    {
        return \strlen($this->value) === 6;
    }

    public function isNoChannel(): bool
    {
        return $this->value === self::NO_CHANNEL;
    }

    public function isCrossBorder(): bool
    {
        return $this->value === self::CROSS_BORDER;
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '');

        if (\preg_match('/\A[A-Z0-9]{6,7}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
