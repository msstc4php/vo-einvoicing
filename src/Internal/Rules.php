<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Internal;

use MSSTC4PHP\ValueObject\EInvoicing\Exception\InvalidEInvoicingIdentifierException;

/**
 * Builds the one refusal every e-invoicing class throws. The message names the type and the reason, never the input or
 * any part of it, not even its length.
 *
 * @internal
 */
final class Rules
{
    private function __construct()
    {
    }

    /**
     * @param non-empty-string $type a display name such as "Leitweg-ID"
     * @param non-empty-string $reason one of the {@see Reason} constants
     */
    public static function fail(string $type, string $reason): InvalidEInvoicingIdentifierException
    {
        return new InvalidEInvoicingIdentifierException(\sprintf('%s %s.', $type, $reason));
    }
}
