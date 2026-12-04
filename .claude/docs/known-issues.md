# Known issues

- `composer-local.json` and lock files are gitignored; never commit them.
- `FR\AddressingIdentifier`: a suffix may contain `_` (G1.115), so `SIREN_<14 digits>_x.y` would also match the suffix
  charset; only `[0-9]{14}(_routing)?` in full is a SIRET/routing form, other 14-digit-led text is a suffix (controller ruling,
  see EINVOICING.md). A SIRET whose first 9 digits differ from the SIREN is refused (G1.80, re-read verbatim in Annexe 7 V1.9).
- `ApiAbsenceTest` names the family's report-only method `hasValidCheckDigit` (singular); only `KsefNumber` has it among
  the absence rows' classes.
