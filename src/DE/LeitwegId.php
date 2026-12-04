<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\DE;

use MSSTC4PHP\ValueObject\EInvoicing\Exception\InvalidEInvoicingIdentifierException;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\LeitwegCheckDigits;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Slice;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * German Leitweg-ID `<coarse>[-<fine>]-<check>` (KoSIT Format-Spezifikation v2.0.2): 2 to 12 digits, an optional fine
 * address of 1 to 30 of `[A-Z0-9]`, two check digits. Spaces are dropped and letters upper-cased. Branch R: the check is
 * reported by {@see self::hasValidCheckDigits()} and never refuses, because IDs issued under KoSIT v1.x used another
 * check and may still be live.
 *
 * @see https://github.com/msstc4php/vo-einvoicing/blob/main/docs/sources/EINVOICING.md "DE Leitweg-ID"
 */
final class LeitwegId extends AbstractStringValueObject
{
    /** The length of the longest stored value (12 + 1 + 30 + 1 + 2); frozen for 0.x. */
    public const int MAX_LENGTH = 46;

    private const string TYPE = 'Leitweg-ID';

    private const string COARSE_PATTERN = '[0-9]{2,12}';

    private const string FINE_PATTERN = '[A-Z0-9]{1,30}';

    /**
     * Builds the ID and computes its check digits. The fine address is upper-cased.
     *
     * @throws InvalidEInvoicingIdentifierException when a part is not valid
     */
    public static function fromParts(string $coarseAddress, ?string $fineAddress = null): self
    {
        $fineAddress = $fineAddress === null ? null : \strtoupper($fineAddress);

        if (
            \preg_match('/\A' . self::COARSE_PATTERN . '\z/', $coarseAddress) !== 1
            || ($fineAddress !== null && \preg_match('/\A' . self::FINE_PATTERN . '\z/', $fineAddress) !== 1)
        ) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        $check = LeitwegCheckDigits::compute($coarseAddress . $fineAddress);
        $middle = $fineAddress === null ? '' : '-' . $fineAddress;

        return new self($coarseAddress . $middle . '-' . $check);
    }

    /**
     * @return non-empty-string
     */
    public function coarseAddress(): string
    {
        return Slice::of($this->value, 0, \strcspn($this->value, '-'));
    }

    /**
     * @return non-empty-string|null
     */
    public function fineAddress(): ?string
    {
        $coarseLength = \strlen($this->coarseAddress());
        $fineLength = \strlen($this->value) - $coarseLength - 4;

        return $fineLength > 0 ? Slice::of($this->value, $coarseLength + 1, $fineLength) : null;
    }

    /**
     * @return non-empty-string
     */
    public function checkDigits(): string
    {
        return Slice::of($this->value, -2);
    }

    /**
     * The first two digits: `01` to `16` name a Bundesland and `99` the Bund; any other pair is kept as it is.
     *
     * @return non-empty-string
     */
    public function stateCode(): string
    {
        return Slice::of($this->value, 0, 2);
    }

    /**
     * Reports the MOD 97-10 check of v2.0; a mismatch is not a refusal (see the class note).
     */
    public function hasValidCheckDigits(): bool
    {
        return LeitwegCheckDigits::isValid($this->coarseAddress() . $this->fineAddress() . $this->checkDigits());
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '');

        if (\preg_match('/\A' . self::COARSE_PATTERN . '(?:-' . self::FINE_PATTERN . ')?-[0-9]{2}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
