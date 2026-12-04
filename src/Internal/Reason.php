<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Internal;

/**
 * The refusal reasons, each the tail of an exception message: "<type> <reason>.".
 *
 * @internal
 */
final class Reason
{
    public const string INVALID_FORMAT = 'has an invalid format';

    private function __construct()
    {
    }
}
