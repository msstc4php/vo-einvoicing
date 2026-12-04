# Architecture

Area directories under `src/` in namespace `MSSTC4PHP\ValueObject\EInvoicing\<Area>\` (added with the classes). Every
value object is a `final` string value object (`AbstractStringValueObject`); the canonical string is the unformatted
identifier. `Exception\InvalidEInvoicingIdentifierException` is the single exception family.

`src/Internal/` holds `@internal final` helpers: `Input` (`compact()`, `trim()`), `Rules::fail()` + `Reason` (the refusal
and its fixed reasons), `Slice` (non-empty substring). `deptrac.yaml` forbids every framework namespace; Doctrine lives
in `vo-einvoicing-doctrine`.
