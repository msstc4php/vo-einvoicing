# msstc4php/vo-einvoicing

Value objects for e-invoicing identifiers: Peppol participant identifiers, EN 16931 electronic addresses and codes,
German Leitweg-ID and GEBA, Italian codice destinatario, Polish KSeF number, French addressing identifier and routing
code. Built on [`msstc4php/vo-base`](https://github.com/msstc4php/vo-base); PHP >= 8.4.

A check or structural rule is enforced only when an official source (standards body, regulator, tax authority,
OpenPeppol, KoSIT, the European Commission, or an unmodified archive copy of one) states it; the notes, with quotes, are
in [`docs/sources/EINVOICING.md`](docs/sources/EINVOICING.md). What a class cannot check from a published source is
checked for format only and listed under "Format only" below.

## Status

0.1.0, pre-1.0: a minor may break, each break is listed in the [`CHANGELOG`](CHANGELOG.md). The promise drafted for 1.0.0
is under [Backward compatibility](#backward-compatibility).

## Install

```bash
composer require msstc4php/vo-einvoicing:^0.1
```

Runtime requirements: `msstc4php/vo-base ^1.4`. No framework; no extension beyond the `ext-bcmath` that `vo-base` requires;
no network access.

## Usage

```php
use MSSTC4PHP\ValueObject\EInvoicing\DE\LeitwegId;
use MSSTC4PHP\ValueObject\EInvoicing\Peppol\ParticipantIdentifier;
use MSSTC4PHP\ValueObject\EInvoicing\PL\KsefNumber;
use MSSTC4PHP\ValueObject\Organisations\EU\VatNumber;      // msstc4php/vo-organisations, not a dependency

$peppol = ParticipantIdentifier::from('iso6523-actorid-upis::9925:BE0123456749');
(string) $peppol;                                // 9925:BE0123456749 (the meta scheme is dropped)
$peppol->scheme();                               // a SchemeCode, 9925
$peppol->toUri();                                // iso6523-actorid-upis::9925:BE0123456749

// The scheme owns the rule for the value; this package checks only the Peppol format.
$vat = VatNumber::from($peppol->value());        // BE0123456749
$vat->hasValidCheckDigit();                      // true

$leitweg = LeitwegId::from('04011000-1234512345-06');
$leitweg->coarseAddress();                       // 04011000
$leitweg->fineAddress();                         // 1234512345
$leitweg->hasValidCheckDigit();                  // true
LeitwegId::fromParts('04011000', '1234512345');  // 04011000-1234512345-06, the check computed

$ksef = KsefNumber::from('5265877635-20250826-0100001AF629-AF');
$ksef->nip();                                    // 5265877635
$ksef->acceptanceDate()->format('c');            // 2025-08-26T00:00:00+00:00
$ksef->technicalPart();                          // 0100001AF629
KsefNumber::tryFrom('5265877635-20250826-0100001AF629-AE');   // null: the CRC-8 is wrong
```

## Classes

All value objects are string value objects (`AbstractStringValueObject`, with `from()`, `tryFrom()`, `isValid()`):
`(string) $vo` and `jsonSerialize()` give the full canonical value, and `equals()` compares it. Identifiers are not
secrets, so there is no `masked()`. A failure is `Exception\InvalidEInvoicingIdentifierException` (`final`, extends vo-base
`InvalidValueObjectException`). Messages read `<type> <reason>.` and contain no part of the input, not even its length.

Every class has a public `MAX_LENGTH` (the longest stored value, in characters), the frozen bound the Doctrine bridge
sizes its columns by.

Branch: **E** the check is enforced (a wrong check is refused, `fromParts()` computes it); **R** report only; **F**
format only. Where a class is F but reports something, the cell says so.

| Class | Source | Branch | Value and accessors |
|---|---|---|---|
| `Peppol\ParticipantIdentifier` | OpenPeppol, Policy for use of Identifiers v4.4.0 | F | 4-digit scheme, `:`, 1-130 of `[A-Za-z0-9._~-]`; case kept, `equals()` ignores case; `of($scheme, $value)` (trims like `from()`), `scheme(): SchemeCode`, `value()`, `toUri()`; the `iso6523-actorid-upis::` prefix is accepted and dropped; any scheme, even removed, is accepted |
| `Peppol\SchemeCode` | OpenPeppol Policy; ISO/IEC 6523 ICD | F | 4 digits; `isPeppolExtension()` (`99xx`) |
| `En16931\ElectronicAddress` | EN 16931 BT-34 / BT-49 (EAS); length is a package ruling | F | EAS scheme (4 digits or 2 letters, stored upper-case) `:` 1-254 characters of UTF-8 without control characters; `of()`, `scheme()`, `identifier()`, `isIcdScheme()` |
| `En16931\InvoiceTypeCode` | UNTDID 1001 as used in EN 16931 | F | 1-3 digits; constants `COMMERCIAL_INVOICE` 380, `CREDIT_NOTE` 381, `CORRECTED_INVOICE` 384, `SELF_BILLED_INVOICE` 389, `PARTIAL_INVOICE` 326; `isCreditNote()` |
| `En16931\PaymentMeansCode` | UNTDID 4461 as used in EN 16931 | F | 1-3 digits or upper-case letters; constants 30, 31, 48, 49, 58, 59 |
| `En16931\VatCategoryCode` | UNCL 5305 as used in EN 16931 | F | 1-2 upper-case letters; the nine constants `S Z E AE K G O L M` |
| `En16931\VatExemptionReasonCode` | EC VATEX code list v9.0 | F, R | `VATEX-` + 2-letter area + `-` + 1-55 of `[A-Z0-9/._-]` (at most 64 characters); `area()`, `isListed()` (report only, against the v9.0 values) |
| `DE\LeitwegId` | KoSIT Leitweg-ID Format-Spezifikation v2.0.2 | R | coarse 2-12 digits, optional `-` fine 1-30 of `A-Z0-9`, `-` 2 check digits, upper-case; `fromParts()`, `coarseAddress()`, `fineAddress()`, `checkDigits()`, `stateCode()`, `hasValidCheckDigit(): bool` (MOD 97-10, never refused) |
| `DE\Geba` | KoSIT GEBA Formatspezifikation v1.0.1 | F | `DE` + 9 digits, optional `-` + 5 digits, optional `.` + 1-8 of `A-Z0-9`, upper-case; `wIdNr()`, `distinguishingMark()`, `subAddress()` |
| `IT\CodiceDestinatario` | Agenzia delle Entrate, Allegato A v1.9.1; FPA12 XSD | F | 6 or 7 of `A-Z0-9`; constants `NO_CHANNEL` `0000000`, `CROSS_BORDER` `XXXXXXX`; `isPublicAdministrationOffice()` (6), `isNoChannel()`, `isCrossBorder()` |
| `PL\KsefNumber` | MF / CIRF `ksef-docs`, OpenAPI `KsefNumber` | E (35), F (36) | `NIP-YYYYMMDD-12 hex-2 hex`; CRC-8 enforced for the 35-character form; the 36-character KSeF 1.0 form is accepted, its check is not known; `fromParts()`, `nip()`, `acceptanceDate()`, `technicalPart()`, `checksum()`, `isLegacyFormat()`, `hasValidCheckDigit(): ?bool` (null for 36 characters) |
| `FR\AddressingIdentifier` | DGFiP Spécifications externes v3.2, Annexes 3 and 7 | F | `SIREN`, `SIREN_SIRET`, `SIREN_SIRET_routing` or `SIREN_suffix`, at most 130 characters; the SIRET must start with the SIREN (G1.80); `mesh(): AddressingMesh`, `siren()`, `siret()`, `routingCode(): ?RoutingCode`, `suffix()` |
| `FR\RoutingCode` | DGFiP Spécifications externes v3.2 | F | 1-100 of `[0-9A-Za-z_-]`, case kept |

`FR\AddressingIdentifier` reads a value in a fixed order: nine digits are a SIREN; `SIREN_` + 14 digits (+ `_` routing
code) is a SIRET or a routing code; any other text in the suffix character set after `SIREN_` is a suffix. A suffix that
is literally shaped like a SIRET with a different root is therefore refused, not read as a suffix.

`PL\KsefNumber` refuses a date that is not a calendar date: the date is assigned by KSeF, so no issued number has one.
The NIP in a KSeF number is not necessarily the seller's, so the class does not claim so.

## Canonical forms and accepted input

The canonical string is the identifier as the standard writes it. Two kinds of input handling exist:

- **compact**: strips ASCII spaces and uppercases ASCII letters; nothing else is accepted. `DE\LeitwegId`, `DE\Geba`,
  `IT\CodiceDestinatario`, `PL\KsefNumber`, `Peppol\SchemeCode`, `En16931\InvoiceTypeCode`, `PaymentMeansCode`,
  `VatCategoryCode`, `VatExemptionReasonCode`.
- **trim**: strips surrounding space, tab, CR and LF only (a NUL or vertical tab at the edge is refused) and keeps case and inner characters. `Peppol\ParticipantIdentifier`
  (case-insensitive for `equals()`, case-sensitive in storage), `En16931\ElectronicAddress` (only the scheme is
  uppercased), `FR\AddressingIdentifier`, `FR\RoutingCode`.

| Class | Input | Canonical |
|---|---|---|
| `Peppol\ParticipantIdentifier` | `iso6523-actorid-upis::9925:be0123456749` | `9925:be0123456749` |
| `En16931\ElectronicAddress` | ` ab:info@example.org ` | `AB:info@example.org` |
| `DE\LeitwegId` | `04011000-1234512345-06` | same (a lower-case fine address is stored upper-case) |
| `DE\Geba` | `de123456789-00001.ab` | `DE123456789-00001.AB` |
| `PL\KsefNumber` | `5265877635-20250826-0100001AF629-AF` | same |
| `IT\CodiceDestinatario` | `abcdef1` | `ABCDEF1` |

A value of the wrong length is refused, never padded.

## Format only

| Class | Why |
|---|---|
| `Peppol\ParticipantIdentifier` | the scheme list is dynamic and states no licence; per-scheme checks are the issuer packages' |
| `Peppol\SchemeCode` | the ICD list is paid and unlicensed; Peppol `99xx` extends it |
| `En16931\ElectronicAddress` | EAS values change every six months; a table would refuse new codes; BT-34 / BT-49 give no length, the 254 bound is a storage ruling |
| `DE\Geba` | the KoSIT text gives no check digit for the W-IdNr |
| `IT\CodiceDestinatario` | no check; existence in IPA / SdI is an online lookup |
| `FR\AddressingIdentifier`, `FR\RoutingCode` | no SIREN / SIRET check digit from an official text; G1.80 (SIRET root equals SIREN) is structural and enforced |
| `En16931\InvoiceTypeCode`, `PaymentMeansCode`, `VatCategoryCode` | UN material, no bundled list; UNCL 5305 shrank to nine codes, so a delisted code must stay valid |
| `En16931\VatExemptionReasonCode` | the list changes every six months; `isListed()` only reports |
| `PL\KsefNumber`, 36 characters | the KSeF 1.0 form has no official CRC text |

`DE\LeitwegId` is report only, not enforced: KoSIT v2.0 changed the check ("Verbessertes Prüfzifferverfahren"), and IDs
issued under v1.x may still be live.

## Left out

- KSeF collective identifier ("identyfikator zbiorczy"): its structure is published only as an image.
- NL OIN, ES DIR3, AT ERB, BE KBO / VAT: no official structure text reached; for Belgium use
  `Peppol\ParticipantIdentifier` with `vo-organisations`.
- Peppol and ICD scheme tables; UNTDID 1001 / 4461 and UNCL 5305 lists and descriptions.
- Per-scheme check digits (SIREN / SIRET, KBO, NIP): `vo-organisations`, `vo-gs1`.
- Online checks (annuaire PPF, IPA, SdI, KSeF API, Peppol SML / SMP): I/O, an adapter's job.

## Third-party data

`En16931\VatExemptionReasonCode::isListed()` compares against the code values of the European Commission's VATEX code
list, version 9.0 (published 2026-10-12 UTC, in use from 2026-11-15 UTC), (c) European Union, licensed under
[CC BY 4.0](https://creativecommons.org/licenses/by/4.0/). Only the code values are bundled; names, descriptions and
remarks are omitted. Attribution and the source file are in [`NOTICE`](NOTICE).

The UNTDID 1001 / 4461 and UNCL 5305 lists are UN material ("All rights reserved") and the Commission's CC BY 4.0 excludes
third-party content, so no UN list or description is bundled and there is no `isListed()` for them: a few constants only.
The Peppol and ICD tables state no licence and are dynamic, so they are not bundled either.

## Backward compatibility

0.x: a minor may break; each break is listed in the CHANGELOG.

Drafted for 1.0.0: from 1.0.0 on, a breaking change needs 2.0. Covered by 1.x:

- public classes, methods and parameter names (named arguments), and return types;
- the canonical (stored) string of every value object, which is also its `__toString()`, JSON value and the `value` key
  of its `__serialize()` payload;
- the `MAX_LENGTH` bounds, and in `vo-einvoicing-doctrine` the type names and column lengths;
- exception classes and their parents.

Rules for minor releases:

- **A minor never refuses a value that an earlier 1.x release accepted.** Through the Doctrine bridge a refused stored
  value would throw on hydration, so a check that gets an official source later is reported only, by a new
  `hasValid...()` method; refusing waits for 2.0. The format-only classes and `DE\LeitwegId` are the ones concerned.
- A minor may accept more (relax a rule), but only values within the frozen `MAX_LENGTH`.
- **The VATEX snapshot is replaced in minors**: a new list version adds codes and may drop some, so `isListed()` may
  change its answer for a value; the value itself is never refused.

Not covered: the wording of exception messages; everything in `Internal\`.

## With the bridges

Every class is a string value object, so `ValueObjectMapper` (vo-base) and every
[framework bridge](https://github.com/msstc4php/vo-base#framework-integration) (Symfony, Laravel, Yii 2, CodeIgniter 4,
Cycle, Spiral) validates, binds and stores it with no codec: the stored value is the canonical string. Type a column, a
property or a parameter with the concrete class.

`msstc4php/vo-einvoicing-doctrine` stores these value objects in Doctrine ORM and MongoDB ODM columns, sized by the
`MAX_LENGTH` constants.

## License

MIT, see [`LICENSE`](LICENSE).
