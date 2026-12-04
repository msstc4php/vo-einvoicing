<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\DE;

use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Slice;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * German GEBA `DE<9 digits>[-<5 digits>][.<1-8 of A-Z0-9>]` (KoSIT GEBA Formatspezifikation v1.0.1): the W-IdNr, an
 * optional distinguishing mark and an optional sub-address. Spaces are dropped and letters upper-cased. Branch F: the
 * KoSIT text gives no check digit for the W-IdNr.
 *
 * @see https://github.com/msstc4php/vo-einvoicing/blob/main/docs/sources/EINVOICING.md "DE GEBA"
 */
final class Geba extends AbstractStringValueObject
{
    /** The length of the longest stored value (11 + 6 + 9); frozen for 0.x. */
    public const int MAX_LENGTH = 26;

    private const string TYPE = 'GEBA';

    /**
     * @return non-empty-string `DE` and nine digits
     */
    public function wIdNr(): string
    {
        return Slice::of($this->value, 0, 11);
    }

    /**
     * @return non-empty-string|null the five digits
     */
    public function distinguishingMark(): ?string
    {
        return \strlen($this->value) > 11 && $this->value[11] === '-' ? Slice::of($this->value, 12, 5) : null;
    }

    /**
     * @return non-empty-string|null
     */
    public function subAddress(): ?string
    {
        $dot = \strpos($this->value, '.');

        return $dot === false ? null : Slice::of($this->value, $dot + 1);
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '');

        if (\preg_match('/\ADE[0-9]{9}(?:-[0-9]{5})?(?:\.[A-Z0-9]{1,8})?\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
