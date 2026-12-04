<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Peppol;

use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * Peppol participant identifier scheme code: four digits. Spaces are dropped. Branch F: no scheme table, so an
 * unknown, deprecated or removed code is still accepted (the list is dynamic and Peppol extends ISO 6523 with `99xx`).
 *
 * @see https://github.com/msstc4php/vo-einvoicing/blob/main/docs/sources/EINVOICING.md "Peppol participant identifier"
 */
final class SchemeCode extends AbstractStringValueObject
{
    /** The length of every stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 4;

    private const string TYPE = 'Peppol scheme code';

    /**
     * True for a code Peppol added beyond ISO 6523 (`99xx`).
     */
    public function isPeppolExtension(): bool
    {
        return \str_starts_with($this->value, '99');
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '');

        if (\preg_match('/\A[0-9]{4}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
