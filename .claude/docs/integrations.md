# Integrations

- `msstc4php/vo-base ^1.4` (`dev-main as 1.4.0` in `composer-local.json`).
- Bridge: `msstc4php/vo-einvoicing-doctrine`; column lengths read the public `MAX_LENGTH` constants.
- No online lookups (Peppol SMP, VIES, registries): an adapter's job.
- Sources are recorded in `docs/sources/EINVOICING.md` with what was reached, archived or unreachable.
- VATEX v9.0 values (EU, CC BY 4.0) are bundled in `src/Internal/VatexCodes.php`; `NOTICE` carries the attribution. The
  replacement of the snapshot is a minor and may change `isListed()`.
- `vo-organisations` is not a dependency: README shows a Peppol value checked with `EU\VatNumber` as usage only.
