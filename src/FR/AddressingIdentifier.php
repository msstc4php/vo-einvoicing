<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\FR;

use MSSTC4PHP\ValueObject\EInvoicing\Internal\Input;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Reason;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Rules;
use MSSTC4PHP\ValueObject\EInvoicing\Internal\Slice;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * French addressing identifier (Peppol ICD 0225): `SIREN`, `SIREN_SIRET`, `SIREN_SIRET_<routing code>` or
 * `SIREN_<suffix>` (DGFiP Annexe 3), at most 130 characters. The SIRET starts with the SIREN (Annexe 7 G1.80). A suffix
 * field is never given together with a SIRET field (G1.93); the part after `SIREN_` is a SIRET or routing form only
 * when it is 14 digits, optionally `_` and a routing code, in full, otherwise a suffix (this package's reading, see
 * EINVOICING.md). Surrounding whitespace is dropped and the case is kept. Branch F: SIREN and SIRET are checked by
 * format only (see vo-organisations).
 *
 * @see https://github.com/msstc4php/vo-einvoicing/blob/main/docs/sources/EINVOICING.md "FR addressing identifier and routing code"
 */
final class AddressingIdentifier extends AbstractStringValueObject
{
    /** The length of the longest stored value (a SIREN, `_` and a 120-character suffix); frozen for 0.x. */
    public const int MAX_LENGTH = 130;

    private const string TYPE = 'French addressing identifier';

    private const string SIRET_FRAGMENT = '[0-9]{14}(?:_[0-9A-Za-z_-]{1,100})?';

    private const string SIRET_PART = '/\A[0-9]{9}_' . self::SIRET_FRAGMENT . '\z/';

    private const string SHAPE = '/\A(?:[0-9]{9}|[0-9]{9}_' . self::SIRET_FRAGMENT
        . '|[0-9]{9}_(?!' . self::SIRET_FRAGMENT . '\z)[0-9A-Za-z._-]+)\z/';

    public function mesh(): AddressingMesh
    {
        if (\strlen($this->value) === 9) {
            return AddressingMesh::Siren;
        }

        if (\preg_match(self::SIRET_PART, $this->value) !== 1) {
            return AddressingMesh::Suffix;
        }

        return \strlen($this->value) === 24 ? AddressingMesh::Siret : AddressingMesh::RoutingCode;
    }

    /**
     * @return non-empty-string the nine digits
     */
    public function siren(): string
    {
        return Slice::of($this->value, 0, 9);
    }

    /**
     * @return non-empty-string|null the fourteen digits
     */
    public function siret(): ?string
    {
        return match ($this->mesh()) {
            AddressingMesh::Siret, AddressingMesh::RoutingCode => Slice::of($this->value, 10, 14),
            default => null,
        };
    }

    public function routingCode(): ?RoutingCode
    {
        return $this->mesh() === AddressingMesh::RoutingCode ? RoutingCode::from(Slice::of($this->value, 25)) : null;
    }

    /**
     * @return non-empty-string|null
     */
    public function suffix(): ?string
    {
        return $this->mesh() === AddressingMesh::Suffix ? Slice::of($this->value, 10) : null;
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::trim($value);

        if (
            \strlen($value) > self::MAX_LENGTH
            || \preg_match(self::SHAPE, $value) !== 1
            || (\preg_match(self::SIRET_PART, $value) === 1 && \substr($value, 10, 9) !== \substr($value, 0, 9))
        ) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
