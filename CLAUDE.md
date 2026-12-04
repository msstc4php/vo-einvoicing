# CLAUDE.md

Guidance for Claude Code in this repository. Deep references live under `.claude/docs/`.

## What this is

`msstc4php/vo-einvoicing`: value objects for e-invoicing identifiers (Peppol participant identifiers, EN 16931
electronic addresses and codes, German Leitweg-ID and GEBA, Italian codice destinatario, Polish KSeF number, French
addressing identifier and routing code). PHP >= 8.4. Namespace `MSSTC4PHP\ValueObject\EInvoicing\`. Framework-agnostic;
Doctrine storage is the separate `vo-einvoicing-doctrine` bridge. Not released yet; this is the scaffold. The source
notes, the authority for every rule, are in `docs/sources/EINVOICING.md`.

## Common commands

Local install against the sibling `../vo-base`: `COMPOSER=composer-local.json composer update
--ignore-platform-req=php`. In CI the install is `composer-ci.json`. `composer-local.json` is gitignored: copy
`composer-ci.json`, add the path repository `{"type": "path", "url": "../vo-base", "options": {"symlink": true}}` and
require `msstc4php/vo-base` as `dev-main as 1.4.0`.

- `COMPOSER=composer-local.json make check`, `make test`, `make fix`.
- Infection: `XDEBUG_MODE=coverage vendor/bin/infection --threads=8 --no-interaction --min-msi=75 --min-covered-msi=75`.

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
