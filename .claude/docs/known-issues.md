# Known issues

- `composer-local.json` and lock files are gitignored; never commit them.
- `FR\AddressingIdentifier`: a suffix may contain `_` (G1.115), so `SIREN_<14 digits>_x.y` would also match the suffix
  charset; only `[0-9]{14}(_routing)?` in full is a SIRET/routing form, other 14-digit-led text is a suffix (controller ruling,
  see EINVOICING.md). A SIRET whose first 9 digits differ from the SIREN is refused (G1.80, re-read verbatim in Annexe 7 V1.9).
- `ApiAbsenceTest` names the family's report-only method `hasValidCheckDigit` (singular); only `KsefNumber` has it among
  the absence rows' classes.
- `PL\KsefNumber`: the 36-character form has no CRC text; `hasValidCheckDigit()` is null for it, `true` for every 35-character
  value (a wrong one was already refused). Dates are validated by `Internal\KsefCalendar`.
- `DE\LeitwegId` is R because of v1.x IDs; `hasValidCheckDigit()` can be false for a live ID.
- `ParticipantIdentifier::equals()` is case-insensitive but `__toString()` keeps case: compare with `equals()`, not `===`.
- `ElectronicAddress`: 254 is a storage ruling, not a source rule; a wider limit is a minor.
- `VatExemptionReasonCode`: accepted shape (64) is wider than any v9.0 code (longest 22).
- The UNECE copyright notice quoted in EINVOICING.md was carried from the research notes and not re-read.
- Examples in README were run through `from()` before commit; rerun them after any rule change.
