<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Internal;

use LogicException;

/**
 * The KSeF number checksum (MF ksef-docs, `faktury/numer-ksef.md`): CRC-8, polynomial 0x07, initial value 0x00, most
 * significant bit first, no reflection, no final XOR, over the first 32 characters of the 35-character number.
 *
 * @internal
 */
final class KsefChecksum
{
    private const int DATA_LENGTH = 32;

    private const int POLYNOMIAL = 0x07;

    private function __construct()
    {
    }

    /**
     * @return non-empty-string the two upper-case hex digits
     *
     * @throws LogicException when the data is not 32 bytes
     */
    public static function compute(string $data): string
    {
        if (\strlen($data) !== self::DATA_LENGTH) {
            throw new LogicException('Malformed KSeF number data.');
        }

        $crc = 0;

        foreach (\str_split($data) as $char) {
            $crc ^= \ord($char);

            for ($bit = 0; $bit < 8; $bit++) {
                $crc = ($crc & 0x80) !== 0 ? (($crc << 1) ^ self::POLYNOMIAL) & 0xFF : ($crc << 1) & 0xFF;
            }
        }

        return \sprintf('%02X', $crc);
    }

    public static function isValid(string $value35): bool
    {
        return \strlen($value35) === self::DATA_LENGTH + 3
            && self::compute(Slice::of($value35, 0, self::DATA_LENGTH)) === Slice::of($value35, -2);
    }
}
