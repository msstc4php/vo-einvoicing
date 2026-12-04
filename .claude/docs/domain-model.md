# Domain model

Branches (authority: the Decision table in `docs/sources/EINVOICING.md`): E enforced, R report only, F format only.

| Class | Branch | Canonical value | `MAX_LENGTH` |
|---|---|---|---|
| `Peppol\ParticipantIdentifier` | F | `<4 digits>:<1-130 of [A-Za-z0-9._~-]>`, case kept, `equals()` case-insensitive | 135 |
| `Peppol\SchemeCode` | F | 4 digits | 4 |
| `En16931\ElectronicAddress` | F | `<EAS scheme upper>:<1-254 chars, no \p{Cc}>` | 259 |
| `En16931\InvoiceTypeCode` / `PaymentMeansCode` / `VatCategoryCode` | F | 1-3 digits / 1-3 `[0-9A-Z]` / 1-2 letters | 3 / 3 / 2 |
| `En16931\VatExemptionReasonCode` | F + R `isListed()` | `VATEX-XX-[A-Z0-9/._-]{1,55}` | 64 |
| `DE\LeitwegId` | R | `coarse[-fine]-check`, upper-case | 46 |
| `DE\Geba` | F | `DE` + 9 digits `[-5 digits][.1-8 alnum]` | 26 |
| `IT\CodiceDestinatario` | F | 6 or 7 `[A-Z0-9]` | 7 |
| `PL\KsefNumber` | E (35) / F (36) | `NIP-date-12 hex-2 hex`, the 36-character form has an inner `-` | 36 |
| `FR\AddressingIdentifier` | F | SIREN, SIREN_SIRET, SIREN_SIRET_routing or SIREN_suffix | 130 |
| `FR\RoutingCode` | F | 1-100 `[0-9A-Za-z_-]` | 100 |

`FR\AddressingMesh` is a backed enum (`Siren`, `Siret`, `RoutingCode`, `Suffix`). `Peppol\ParticipantIdentifier::scheme()`
returns a `SchemeCode`.
