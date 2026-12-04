# CLAUDE.md

Guidance for Claude Code in this repository. Deep references live under `.claude/docs/`.

## What this is

`msstc4php/vo-einvoicing`: value objects for e-invoicing identifiers (Peppol participant identifiers, EN 16931
electronic addresses and codes, German Leitweg-ID and GEBA, Italian codice destinatario, Polish KSeF number, French
addressing identifier and routing code). PHP >= 8.4. Namespace `MSSTC4PHP\ValueObject\EInvoicing\`. Framework-agnostic;
Doctrine storage is the separate `vo-einvoicing-doctrine` bridge. 0.1.0 (2026-12-04 UTC). The source notes, the
authority for every rule, are in `docs/sources/EINVOICING.md`.

## Common commands

Local install against the sibling `../vo-base`: `COMPOSER=composer-local.json composer update
--ignore-platform-req=php`. In CI the install is `composer-ci.json`. `composer-local.json` is gitignored: copy
`composer-ci.json`, add the path repository `{"type": "path", "url": "../vo-base", "options": {"symlink": true}}` and
require `msstc4php/vo-base` as `dev-main as 1.4.0`.

- `COMPOSER=composer-local.json make check`, `make test`, `make fix`.
- Infection (the Gates command, `--threads=8`, never `make infection`): `XDEBUG_MODE=coverage vendor/bin/infection --threads=8 --no-interaction --min-msi=75 --min-covered-msi=75`.

Never commit `composer-local.json` or a lock file.

## Standard

Tool configuration is byte-identical to the `php84` templates of `msstc4symfony/bundle-standard` (`v4.2.0`); CI's
`templates` job enforces it. Do not edit `.php-cs-fixer.dist.php`, `rector.php`, `phpstan*.neon`, `phpunit.xml.dist`,
`infection.json5`, `Makefile` or `.gitignore` here. The hex layout of that standard does not apply.

A check or structural rule is enforced only when `docs/sources/EINVOICING.md` quotes an official source for it;
otherwise format only. Exception messages never contain the input or any part of it. A value that is still valid is
never refused: a later-found check becomes a report-only `hasValid...()`.

Input goes through `Internal\Input` (`compact()` or `trim()`); every refusal is `Internal\Rules::fail()` with an
`Internal\Reason` constant.

## Decision table

`docs/sources/EINVOICING.md` ("Decision table") is the authority for each class's branch: E enforced, R report only,
F format only. Change a branch only after reading an official text and updating that file in the same commit. Built:
E `PL\KsefNumber` (35 characters only); R `DE\LeitwegId`, `En16931\VatExemptionReasonCode::isListed()`; every other
class is F.

## Gotchas

- `Peppol\ParticipantIdentifier`: `equals()` ignores case (the value is case-insensitive, POLICY 2; the `iso6523-actorid-upis::` prefix is matched case-sensitively, POLICY 5)
  but the stored string keeps the input case; `toUri()` and the dropped `iso6523-actorid-upis::` prefix rest on the
  Policy's examples, not a quoted rule. Any scheme is accepted, including removed ones.
- `DE\LeitwegId` is R, not E, because KoSIT v2.0 changed the check and v1.x IDs may be live; never refuse on the check.
- `PL\KsefNumber`: the 36-character KSeF 1.0 form is accepted and `hasValidCheckDigit()` is null for it; a non-calendar
  date is refused (the date is assigned by KSeF).
- `FR\AddressingIdentifier` parse order: 9 digits SIREN; `[0-9]{9}_[0-9]{14}(_routing)?` in full is SIRET/routing and its
  root must equal the SIREN (G1.80); any other `SIREN_` + `[0-9A-Za-z._-]+` is a Suffix, though a suffix may contain `_`.
- `En16931\ElectronicAddress`: the 254-character identifier bound is a storage ruling with no source; the scheme is
  accepted in any case and stored upper-case.
- `VatExemptionReasonCode` accepts a wider shape than v9.0 uses (up to 64 characters) so a future code keeps working;
  `isListed()` only reports. No UN lists (UNTDID 1001 / 4461, UNCL 5305), no Peppol or ICD table is bundled.
- The VATEX values come from `NOTICE`'s source file; the file is not copied into the package.
