<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Internal;

use LogicException;

/**
 * The Leitweg-ID check of KoSIT Format-Spezifikation v2.0.2: ISO/IEC 7064 MOD 97-10 over the coarse and fine address
 * without hyphens, letters read as A = 10 ... Z = 35. The remainder is carried digit by digit, so no big-number
 * extension is needed.
 *
 * @internal
 */
final class LeitwegCheckDigits
{
    private const int MODULUS = 97;

    private function __construct()
    {
    }

    /**
     * @return non-empty-string the two check digits
     *
     * @throws LogicException when the body is not one or more of `[0-9A-Z]`
     */
    public static function compute(string $body): string
    {
        if (\preg_match('/\A[0-9A-Z]+\z/', $body) !== 1) {
            throw new LogicException('Malformed Leitweg-ID body.');
        }

        $check = self::MODULUS + 1 - self::remainder($body . '00');

        return \sprintf('%02d', $check);
    }

    public static function isValid(string $bodyWithCheck): bool
    {
        return \preg_match('/\A[0-9A-Z]+[0-9]{2}\z/', $bodyWithCheck) === 1 && self::remainder($bodyWithCheck) === 1;
    }

    /**
     * @param non-empty-string $value `[0-9A-Z]` only
     */
    private static function remainder(string $value): int
    {
        $remainder = 0;

        foreach (\str_split($value) as $char) {
            $number = \ord($char);

            if ($number >= \ord('A')) {
                $letter = $number - \ord('A') + 10;
                $remainder = self::step($remainder, \intdiv($letter, 10));
                $remainder = self::step($remainder, $letter % 10);

                continue;
            }

            $remainder = self::step($remainder, $number - \ord('0'));
        }

        return $remainder;
    }

    private static function step(int $remainder, int $digit): int
    {
        return ($remainder * 10 + $digit) % self::MODULUS;
    }
}
