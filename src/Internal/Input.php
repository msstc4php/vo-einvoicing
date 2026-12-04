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
     * Drops ASCII spaces and each byte of `$separators` and uppercases ASCII letters only; any other byte is left for
     * the caller's shape check to refuse.
     *
     * @param string $separators the printed form's separator bytes of one class, for example "./-"
     */
    public static function compact(string $value, string $separators): string
    {
        $drop = ' ' . $separators;

        return \strtoupper(\strtr($value, \array_fill_keys(\str_split($drop), '')));
    }

    /**
     * Strips surrounding whitespace only; case and inner characters are kept.
     */
    public static function trim(string $value): string
    {
        return \trim($value);
    }
}
