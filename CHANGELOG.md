# Changelog

## [0.1.0] - 2026-12-04

### Added

- Package scaffold: `Exception\InvalidEInvoicingIdentifierException`, the `Internal\` input, reason and slice helpers,
  `docs/sources/EINVOICING.md` (the official source of every rule, with quotes).
- Peppol: `Peppol\ParticipantIdentifier` (case-insensitive `equals()`, case kept in storage, `iso6523-actorid-upis::`
  prefix accepted, `toUri()`) and `Peppol\SchemeCode` (`isPeppolExtension()`).
- EN 16931: `En16931\ElectronicAddress` (EAS scheme in any case, stored upper-case, identifier 1-254 characters),
  `InvoiceTypeCode`, `PaymentMeansCode` and `VatCategoryCode` (format and constants, no UN list), and
  `VatExemptionReasonCode` with a report-only `isListed()` against the VATEX v9.0 code values (CC BY 4.0, see `NOTICE`).
- Germany: `DE\LeitwegId` (MOD 97-10 check reported by `hasValidCheckDigit()`, never refused; `fromParts()`) and
  `DE\Geba` (W-IdNr, distinguishing mark, sub-address).
- Italy: `IT\CodiceDestinatario`.
- Input handling: surrounding space, tab, CR and LF are trimmed (a NUL or vertical tab is refused); `of()` normalises
  as `from()`; no extension beyond `vo-base`'s `ext-bcmath` is needed.
- Poland: `PL\KsefNumber` (CRC-8 enforced for the 35-character form, the 36-character KSeF 1.0 form accepted with a null
  check; `fromParts()`).
- France: `FR\AddressingIdentifier` with `FR\AddressingMesh`, and `FR\RoutingCode`.
