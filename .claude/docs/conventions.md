# Conventions

- Source rule: a check or structural rule is enforced only with an official text quoted in `docs/sources/EINVOICING.md`.
- Messages are `<type> <reason>.` built by `Internal\Rules::fail()`; never any part of the input.
- `EInvoicingContractTest::rows()` has one row per class (`class => [longest accepted sample, refused samples]`);
  `ApiAbsenceTest::absent()` pins methods that are deliberately absent.
- Tool configs are byte-identical to bundle-standard `v4.2.0` `php84` templates; never edit them.
- Infection: `--threads=8`, never `make infection`.
