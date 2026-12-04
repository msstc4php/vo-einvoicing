# Architecture

Area directories under `src/` in namespace `MSSTC4PHP\ValueObject\EInvoicing\<Area>\` (`Peppol`, `En16931`, `DE`, `IT`, `PL`, `FR`). Every
value object is a `final` string value object (`AbstractStringValueObject`); the canonical string is the unformatted
identifier. `Exception\InvalidEInvoicingIdentifierException` is the single exception family.

`src/Internal/` holds `@internal final` helpers: `Input` (`compact()`, `trim()`), `Rules::fail()` + `Reason` (the refusal
and its fixed reasons), `Slice` (non-empty substring). `deptrac.yaml` forbids every framework namespace; Doctrine lives
in `vo-einvoicing-doctrine`.

Also in `Internal\`: `LeitwegCheckDigits` (MOD 97-10), `KsefChecksum` (CRC-8) and `KsefCalendar` (date validity),
`VatexCodes` (the VATEX v9.0 code values, see `NOTICE`).
