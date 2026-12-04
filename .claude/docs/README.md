# Internal knowledge base

Engineer notes for `msstc4php/vo-einvoicing`. Team-readable, not user-facing documentation.

| File | What it answers |
|---|---|
| [architecture.md](architecture.md) | Layout under `src/`, the `Internal\` helpers |
| [domain-model.md](domain-model.md) | Value objects and their E/R/F branches |
| [integrations.md](integrations.md) | vo-base, the Doctrine bridge, how sources are read |
| [known-issues.md](known-issues.md) | Source gaps and decisions that cost time |
| [conventions.md](conventions.md) | Helpers, tests, source rule |

Related: `docs/sources/EINVOICING.md` (the authority for every rule), `../vo-einvoicing-doctrine/.claude/docs/`.

## Scaffold facts

- `Internal\Input::compact($value)` drops ASCII spaces, then ASCII-uppercases;
  `Input::trim()` strips surrounding space, tab, CR and LF only (NUL and vertical tab stay and are then refused by the
  shape) and keeps case and inner characters. `ElectronicAddress::of()` and `ParticipantIdentifier::of()` normalise as `from()`.
- `Internal\Rules::fail($type, $reason)` is the only way to build the refusal: `<type> <reason>.`, never any input.
- `tests/Unit/EInvoicingContractTest::rows()` and `ApiAbsenceTest::absent()` hold one row per class; every new class adds its row.
