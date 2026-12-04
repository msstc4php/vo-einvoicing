<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Internal;

/**
 * Reduces printed input to the form a shape check then judges.
 *
 * @internal
 */
final class Input
{
    private function __construct()
    {
    }

    /**
     * Drops ASCII spaces and uppercases ASCII letters only; any other byte is left for the caller's shape check to
     * refuse.
     */
    public static function compact(string $value): string
    {
        return \strtoupper(\str_replace(' ', '', $value));
    }

    /**
     * Strips surrounding space, tab, CR and LF only (not NUL or vertical tab); case and inner characters are kept.
     */
    public static function trim(string $value): string
    {
        return \trim($value, " \t\r\n");
    }
}
