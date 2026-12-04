# E-invoicing identifier sources

Every rule that `vo-einvoicing` enforces or reports is quoted here from an official source: a standards body, a
regulator, a tax authority, OpenPeppol, KoSIT, the European Commission, or an unmodified Internet Archive copy of one of
them. An aggregator is used only to find the official text, never as the authority. What could not be read is marked
**unreachable** or **not confirmed**, with what was tried; such a rule is never enforced or reported (the class is
format only, or not built).

Branches: **E** = the check is enforced (a wrong check is refused; `fromParts()` computes it); **R** = report only
(`hasValid…(): ?bool` or `isListed…(): bool`, the value is accepted whatever the check gives); **F** = format only
(length and character set, no check).

Status words: **reached** (read the source text on the official host), **archive** (Internet Archive copy of an
official page or file), **unreachable** (could not be read), **not confirmed** (only a secondary statement was found).

Read window: 2026-12-04, 06:30Z to 07:05Z (UTC), within Task 0; text only (HTML, PDF via `pdftotext`,
XLSX / genericode / JSON / XSD read as data), nothing executed. Two sources were read once more after the window, at
07:12Z to 07:13Z (UTC), for the open points of Task 0: DGFiP Annexe 7 (see
[FR addressing](#fr-addressing-identifier-and-routing-code)) and the VATEX v9.0 genericode (see
[EN 16931 code lists](#en-16931-code-lists-and-vatex)); their rows say so. Quotes are verbatim; the English line under a
non-English quote is a translation.

Controller rulings of the spec (2026-12-04 UTC), verbatim:

- `DE\LeitwegId` is R, not E: KoSIT v2.0 changed the check ("Verbessertes Prüfzifferverfahren"); IDs issued under
  v1.x may still be live and must not be refused.
- UNTDID 1001 / 4461 and UNCL 5305 are UN material ("All rights reserved"); the EC's CC BY 4.0 excludes third-party
  material. So no bundled list and no `isListed…()` for them: format plus a few constants (e.g. 380, 381, 384, 389,
  326; 30, 31, 48, 49, 58, 59; the 9 VAT categories), which are facts quoted in EN 16931 usage, not the list.
- The Peppol participant-scheme list and the ICD list are not bundled (no licence stated; dynamic).

## Decision table

| Class | Branch | Section | Read (UTC) |
|---|---|---|---|
| `Peppol\ParticipantIdentifier` | F | [Peppol participant identifier](#peppol-participant-identifier) | 2026-12-04 06:30Z-07:05Z |
| `Peppol\SchemeCode` | F | [Peppol participant identifier](#peppol-participant-identifier), [ISO/IEC 6523 ICD](#isoiec-6523-icd-list) | 2026-12-04 06:30Z-07:05Z |
| `En16931\ElectronicAddress` | F | [EN 16931 code lists](#en-16931-code-lists-and-vatex) | 2026-12-04 06:30Z-07:05Z |
| `DE\LeitwegId` | R | [DE Leitweg-ID](#de-leitweg-id) | 2026-12-04 06:30Z-07:05Z |
| `DE\Geba` | F | [DE GEBA](#de-geba) | 2026-12-04 06:30Z-07:05Z |
| `IT\CodiceDestinatario` | F | [IT Codice Destinatario](#it-codice-destinatario) | 2026-12-04 06:30Z-07:05Z |
| `PL\KsefNumber` | E (35 characters; the 36-character form is accepted, check null) | [PL numer KSeF](#pl-numer-ksef) | 2026-12-04 06:30Z-07:05Z |
| `FR\AddressingIdentifier` | F (SIRET root must equal the SIREN: refused as `INVALID_FORMAT`, G1.80) | [FR addressing](#fr-addressing-identifier-and-routing-code) | 2026-12-04 06:30Z-07:05Z; Annexe 7 again 07:12Z |
| `FR\RoutingCode` | F | [FR addressing](#fr-addressing-identifier-and-routing-code) | 2026-12-04 06:30Z-07:05Z |
| `En16931\InvoiceTypeCode` | F | [EN 16931 code lists](#en-16931-code-lists-and-vatex) | 2026-12-04 06:30Z-07:05Z |
| `En16931\PaymentMeansCode` | F | [EN 16931 code lists](#en-16931-code-lists-and-vatex) | 2026-12-04 06:30Z-07:05Z |
| `En16931\VatCategoryCode` | F | [EN 16931 code lists](#en-16931-code-lists-and-vatex) | 2026-12-04 06:30Z-07:05Z |
| `En16931\VatExemptionReasonCode` | F (report-only `isListed()` against VATEX v9.0) | [EN 16931 code lists](#en-16931-code-lists-and-vatex) | 2026-12-04 06:30Z-07:05Z; genericode again 07:12Z |

## Summary

| Topic | Source | Status | What it fixes | Licence / terms |
|---|---|---|---|---|
| Peppol participant identifier | OpenPeppol, Policy for use of Identifiers v4.4.0 (2025-02-06) | reached | 1-130 characters of `[A-Za-z0-9._~-]`, case-insensitive, meta scheme `iso6523-actorid-upis` | Document CC BY-NC-ND 4.0 (rules quoted, not redistributed) |
| Peppol code list | OpenPeppol eDEC Code Lists v9.8 (2026-11-26) | reached | 106 rows, dynamic; not used for refusal | No licence stated for the data; not bundled |
| ISO/IEC 6523 ICD | 6523 RA, "ICD List Sorted by Name of Scheme, as of 2026-07-26" | archive | 4-digit ICD | No licence statement; not bundled |
| Leitweg-ID | KoSIT, Format-Spezifikation v2.0.2 (28.07.2021) | reached | structure, lengths, MOD 97-10 check, example | No licence statement; algorithm quoted only |
| GEBA | KoSIT, GEBA Formatspezifikation v1.0.1 (15.12.2025) | reached | `DE` + 9 digits, `-` + 5 digits, `.` + 1-8 | No licence statement |
| Codice Destinatario | Agenzia delle Entrate, Allegato A v1.9.1; FPA12 XSD v1.2.4; tabular v1.5 | reached | 7 / 6 characters, reserved values | No licence statement |
| numer KSeF | MF / CIRF `ksef-docs`; OpenAPI `KsefNumber`; MF leaflet | reached | 35 characters, CRC-8 (0x07, 0x00), 36-character legacy form | Repo MIT |
| FR addressing | DGFiP, Spécifications externes v3.2 (2026-04-30), Annexes 3 and 7 | reached | four meshes, character sets, ICD lengths, G1.80 | No licence stated; no table needed |
| EN 16931 code lists | European Commission DIGITAL registry (v18, VATEX v9.0, EAS v17.0) | reached | code values; VATEX 106 rows | EC legal notice CC BY 4.0, third-party excluded |

## Peppol participant identifier

OpenPeppol, *Policy for use of Identifiers* v4.4.0, 2025-02-06, status reached,
<https://docs.peppol.eu/edelivery/policies/Peppol-EDN-Policy-for-use-of-identifiers-4.4.0-2025-02-06.pdf>. The
copyright page releases the document "under the terms of the Creative Commons Licence" CC BY-NC-ND 4.0
(<https://creativecommons.org/licenses/by-nc-nd/4.0/>): the rules are stated in the package's own words and quoted here
as short extracts; the document is not redistributed.

POLICY 1:

> "MUST be at least 1 character long (excluding the numeric identifier scheme)"; "MUST NOT be more than 130 characters
> long (excluding the numeric identifier scheme)"; "MUST only contain letters (a-z, A-Z), numeric digits (0-9), the
> minus sign (-), the period character (.), the underscore character (_) or the tilde character (~) from the invariant
> character set of ISO-8859-1"
>
> 1 to 130 characters of `[A-Za-z0-9._~-]`, the scheme not counted. A footnote bases the set on the unreserved
> characters of RFC 3986.

POLICY 2:

> "All Participant Identifier values have to be treated case insensitive even if the underlying scheme requires a case
> sensitive value."
>
> Examples of the policy: "0088:abc is equal to 0088:ABc", "0088:abc is NOT equal to 0010:abc". So `equals()` compares
> case-insensitively and per scheme.

POLICY 3: an identifier is "An Identifier Scheme" plus "The value provided by this Identifier Scheme" (example `0088`
and `1234567890128`).

POLICY 4a:

> "Rows with the state "removed" MUST NOT be used at all"
>
> A network rule for new messages. An archived invoice can carry such a scheme, so the value object never refuses a
> deprecated, removed or unknown scheme.

POLICY 5:

> The meta scheme is "iso6523-actorid-upis"; "This Meta Scheme is always case sensitive"; it "may be omitted in
> documents".
>
> The optional `iso6523-actorid-upis::` prefix is accepted and dropped.
>
> The Policy writes the full identifier as the meta scheme, `::`, the scheme and the value (`iso6523-actorid-upis::0088:...`)
> in its identifier examples; the `::` form is not among the extracts quoted above and was not re-read, so `toUri()`
> and the dropped prefix rest on that examples section of the Policy, not on a quoted rule.

POLICY 6:

> "The codes starting with “99” are extending this code set"
>
> So a scheme code is Peppol's, not ISO's; `Peppol\SchemeCode::isPeppolExtension()` is true for `99xx`.

POLICY 7 (SML DNS name): SHA-256 of the lower-cased value, Base32 without padding, then `.iso6523-actorid-upis.` and the
zone; worked example `0088:123abc` gives `Y7DZFXAF3D4CJZ4KCGRXTEC6TWVCGA4KY7ZWA5BOIF6MSWD4TDRQ`. A pure computation and a
candidate `smlHashLabel()` for 0.2; no lookup.

Peppol code list "Participant identifier schemes", eDEC Code Lists v9.8 (2026-11-26, 106 rows; JSON / XML / XLSX /
genericode), status reached, <https://docs.peppol.eu/edelivery/codelists/>:

> "The code lists presented here, are referenced by the Peppol Policy for use of Identifiers and are mandatory in the
> Peppol Network." / "these are dynamic lists"
>
> Rows carry active / deprecated / removed. Example patterns: 0204 `[0-9]{2,12}(\-[0-9A-Z]{0,30})?\-[0-9]{2}`, 0246
> `DE[0-9]{9}(-[0-9]{5})?(\.[0-9A-Z]{1,8})?`, 0225 `[A-Z-a-z0-9_\-\.]{1,130}`, 0208 `[01][0-9]{9}` with "Check digit:
> mod97" citing python-stdnum (not issuer text).

**No licence is stated for the data**: the page's HTML template carries an Apache-2.0 header and the repository README
says only the tools are Apache-2.0. The list is dynamic and would refuse new codes, so it is **not bundled** and not
used for refusal. Per-scheme checks (0208, 9925, 0190 and the like) belong to the issuer packages (`vo-organisations`,
`vo-gs1`), not here.

Outcome: **F** for `Peppol\ParticipantIdentifier`: `NNNN:value`, scheme 4 digits, value 1 to 130 of `[A-Za-z0-9._~-]`,
case-insensitive equality, no scheme table. **F** for `Peppol\SchemeCode`: exactly 4 digits.
`En16931\ElectronicAddress` (BT-34 / BT-49) is **F**: an EAS scheme (4 digits, or two ASCII letters in any case, stored upper-case; ruling below)
and a non-empty identifier, see [EN 16931 code lists](#en-16931-code-lists-and-vatex).

## ISO/IEC 6523 ICD list

ISO/IEC 6523 Registration Authority, "ICD List Sorted by Name of Scheme, as of 2026-07-26", status **archive**,
<https://web.archive.org/web/20261015205321id_/http://iso6523.info/icd_list.pdf> (the live host now serves an unrelated
page):

> "ISO/IEC 6523-2 (Part 2): the process Registration Authority uses to accept/reject applications, assign a 4-digit ICD
> code"

No licence statement; the ISO standard text is paid. Outcome: **F** (4 digits); the list is **not bundled**.

## DE Leitweg-ID

KoSIT, *Leitweg-ID Format-Spezifikation* v2.0.2, Fassung vom 28.07.2021, status reached,
<https://xeinkauf.de/app/uploads/2022/11/Leitweg-ID-Formatspezifikation-v2-0-2-1.pdf>. No licence statement; the
algorithm is quoted only.

> "Die Leitweg-ID setzt sich aus drei Bestandteilen zusammen: Grobadressierung, Feinadressierung sowie Prüfziffer. Die
> Grobadressierung und Prüfziffer sind Pflichtbestandteile, die Feinadressierung ist ein optionaler Bestandteil."
>
> Three parts: coarse address, fine address, check digits; coarse and check are mandatory, fine is optional.

Lengths: coarse "Minimum: 2 Stellen, Maximum: 12 Stellen"; fine "Maximum: 30 Stellen"; total "minimal 5 Stellen und maximal
46 Stellen".

> Feinadressierung: "Buchstaben aus dem lateinischem Alphabet (A-Z, nicht case-sensitiv) und den Ziffern 0-9";
> "empfohlen, die Feinadressierung mit einem Buchstaben beginnen zu lassen"
>
> Letters A-Z (not case-sensitive) and digits; starting with a letter is a recommendation, not a rule. Peppol's 0204
> regex is upper-case only, so the value is canonicalised to upper case.

Element 1 (coarse address, first two digits): Bundesland codes 01 to 16 and "99 Bund".

The check:

> "berechnet sich aus den Bestandteilen Grobadressierung und Feinadressierung ohne Bindestrichminus-Zeichen"; letters
> "durch deren Position im Alphabet ersetzt, beginnend bei A = 10, B = 11 bis Z = 35"; "Zwei Nullen (0) werden angefügt";
> worked example "04011000123451234500 mod 97 = Rest = 92", "98 – 92 = 06"; verification: "Wenn der Rest 1 ist, dann ist
> es eine valide Leitweg-ID."
>
> The check digits come from the coarse and fine parts without the hyphens; letters become numbers (A = 10 ... Z = 35);
> two zeros are appended; check = 98 minus (number mod 97); an ID is valid when the remainder over the whole is 1.
> Worked example: `04011000-1234512345-06`. ISO/IEC 7064:2003 MOD 97-10, per the specification.

Change log 3.4 (v1.2 to 2.0): "Verbessertes Prüfzifferverfahren". IDs issued under v1.x used another check and may
still be live.

Outcome: **R** (controller ruling above). `DE\LeitwegId` accepts the structure, upper-cases, decodes `stateCode()`,
`coarseAddress()`, `fineAddress()`, `checkDigits()`; `fromParts()` computes the check;
`hasValidCheckDigit(): bool` reports it and never refuses. A later minor may turn it into E if the owner rules that no
v1.x IDs remain.

## DE GEBA

KoSIT, *GEBA Formatspezifikation* v1.0.1, Fassung vom 15.12.2025, status reached,
<https://xeinkauf.de/app/uploads/2025/12/GEBA-Formatspezifikation-v1.0.1-2025.12.15.pdf>. No licence statement.

> "Eine GEBA beginnt immer mit der W-IdNr … d.h. mit „DE" und 9 Ziffern"; suffix "-" und "genau 5 Ziffern"; sub-address
> "." und "1 bis 8 Zeichen", "case-insensitive"
>
> Starts with the W-IdNr, i.e. `DE` and 9 digits; the distinguishing mark is `-` and exactly 5 digits; the sub-address
> is `.` and 1 to 8 characters, case-insensitive.

Section 2.3 (Unter-Adressierung), read again 2026-12-04 UTC:

> "Besteht aus 1 bis 8 Zeichen"; "Nutzt ausschließlich die folgenden alpha-numerischen Zeichen: abcdefghijklmnopqrstuvwxyz
> ABCDEFGHIJKLMNOPQRSTUVWXYZ 0123456789"; "Ohne Beachtung der Groß-Kleinschreibung („case-insensitive")"
>
> The sub-address is 1 to 8 ASCII letters or digits, case-insensitive; no underscore, tilde or hyphen. Stored upper-case.

The Peppol 0246 pattern is `DE[0-9]{9}(-[0-9]{5})?(\.[0-9A-Z]{1,8})?`. The W-IdNr check digit is not in this text.
Outcome: **F** with decoders `wIdNr()`, `distinguishingMark()`, `subAddress()`. (The family's `EU\VatNumber` DE check is
report only through the BMF text, a separate source.)

## IT Codice Destinatario

Agenzia delle Entrate, *Allegato A - Specifiche tecniche* v1.9.1 (in force from 2026-05-15), status reached,
<https://www.agenziaentrate.gov.it/portale/documents/d/guest/allegato-a-specifiche-tecniche-vers-1-9-1>. No licence
statement (no table needed).

> "deve contenere un valore alfanumerico di 7 caratteri"
>
> Must be an alphanumeric value of 7 characters.

> "‘0000000’ … PEC …"; "se … CodiceDestinatario contiene il valore “0000000” ed è valorizzato … PECDestinatario, il
> SdI inoltra il file alla casella di posta elettronica certificata"
>
> `0000000` together with a PEC address: the SdI forwards the file to the certified mailbox.

> "‘XXXXXXX’, in caso di fattura emessa verso soggetti non stabiliti in Italia"
>
> `XXXXXXX` for an invoice to a party not established in Italy. The SdI rejects it (error 00313) unless the buyer's
> `IdPaese` differs from `IT`: a cross-field rule, not the value object's business.

FPA12 (public administration, 6 characters): XSD `Schema_VFPA12_v1.2.4.xsd` (fatturapa.gov.it),
<https://www.fatturapa.gov.it/export/documenti/fatturapa/v1.5/Schema_VFPA12_v1.2.4.xsd>, `CodiceDestinatarioType`
pattern `[A-Z0-9]{6,7}`; tabular representation v1.5:

> "Per le fatture verso la PA (… FPA12) contiene il codice, di 6 caratteri, dell'ufficio destinatario … rubrica “Indice
> PA”"
>
> For invoices to the public administration the field holds the 6-character code of the receiving office, from the
> "Indice PA" directory.

Error text of the same table: "00427: … di 7 caratteri non ammesso (per FPA)" and "… di 6 caratteri non ammesso (per
FPR)": a 6-character code goes with the PA format, a 7-character code with the private one. Existence in the IPA
directory is an online check, an adapter's job.

Outcome: **F**: `[A-Z0-9]{6}` or `[A-Z0-9]{7}`; constants `NO_CHANNEL = '0000000'`, `CROSS_BORDER = 'XXXXXXX'`;
`isPublicAdministrationOffice()` is length 6.

## PL numer KSeF

Ministry of Finance / CIRF, repository `ksef-docs` (MIT, `LICENSE.txt`), `faktury/numer-ksef.md` (commit 2025-09-25) and
`open-api.json` schema `KsefNumber`, status reached,
<https://github.com/CIRFMF/ksef-docs/blob/main/faktury/numer-ksef.md>; the repository is linked from
ksef.podatki.gov.pl ("Wsparcie dla integratorów"). MF leaflet "Z czego składa się numer KSeF?", status reached,
<https://ksef.podatki.gov.pl/media/pebnjq5y/ksef-numer-ksef.pdf>.

> "Zawsze ma długość **35 znaków**"; "suma kontrolna CRC-8"; "Polinom: `0x07`", "Wartość początkowa: `0x00`"
>
> Always 35 characters; checksum CRC-8; polynomial 0x07; initial value 0x00.

Structure (leaflet): "9999999999-RRRRMMDD-FFFFFFFFFFFF-FF" = "NIP sprzedawcy*", "data przesłania faktury do KSeF", "część
techniczna składająca się z 12 znaków", "suma kontrolna (wartość wyliczana automatycznie)". The NIP can be the buyer's
(self-billing), a bailiff's, a tax representative's, a local-government sub-unit's or a VAT-group member's, so the
class does not claim it is the seller's.

ksef-docs: "`FFFFFFFFFFFF` – część techniczna … tylko [0–9 A–F], wielkie litery"; validation "Rozdzielenie części danych
(32 znaki) i sumy kontrolnej (2 znaki)" (split the data part, 32 characters, from the checksum, 2 characters). Reflection
and final XOR are not stated; a plain MSB-first CRC-8 reproduces the example.

Example `5265877635-20250826-0100001AF629-AF`: CRC-8 (polynomial 0x07, initial 0x00) of the first 32 characters,
recomputed for this document, is `AF`, which matches the last two characters.

OpenAPI `KsefNumber`: minLength 35, maxLength 36, pattern
`^([1-9](\d[1-9]|[1-9]\d)\d{7})-(20[2-9][0-9]|2[1-9]\d{2}|[3-9]\d{3})(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])-([0-9A-F]{6})-?([0-9A-F]{6})-([0-9A-F]{2})$`.

> "Numer KSeF o długości 36 znaków jest akceptowany, by zachować kompatybilność wsteczną z KSeF 1.0"
>
> A 36-character KSeF number is accepted to stay backward compatible with KSeF 1.0.

The date is "data przesłania faktury do KSeF", assigned by KSeF itself, so a non-calendar date cannot be issued and is
refused as `INVALID_FORMAT` (controller ruling 2026-12-04 UTC).

Outcome: **E** for the 35-character KSeF 2.0 form (CRC-8 over the first 32 characters; a wrong check is refused,
`fromParts()` computes it). The 36-character KSeF 1.0 form (hyphen inside the technical part) has no official CRC text:
it is accepted by format only and `hasValidCheckDigit()` returns `null`; `isLegacyFormat()` tells them apart.

The collective identifier ("identyfikator zbiorczy", 35 characters, `collectiveIdentifierNumber` min / max 35 in the
OpenAPI) is **not built**: its structure is shown only as an image on
<https://ksef.podatki.gov.pl/informacje-ogolne-ksef-20/numer-ksef-i-zbiorczy-identyfikator/>.

## FR addressing identifier and routing code

DGFiP, *Spécifications externes de la facturation électronique* v3.2 (2026-04-30): Dossier général v3.2, Annexe 3
(annuaire) V1.8, Annexe 7 (règles de gestion) V1.9; status reached,
<https://www.impots.gouv.fr/specifications-externes-b2b> (zip `specifications-externes-v3.2.zip`). No licence stated;
no table needed. First read in the window; Annexe 7 and Annexe 3 read again on 2026-12-04 07:12Z (UTC) for the open
point below.

Dossier général: the meshes are "unité légale (SIREN)", "établissement (SIRET)", "code routage", "suffixe"; "Il est
fortement recommandé de créer des suffixes à la signification claire …" and not to confuse a suffix with a SIRET.

Annexe 3 (annuaire), the addressing identifier:

> "Code unique définissant une maille d'adressage. Ce code est obtenu en concaténant les valeurs renseignées dans les
> balises DT-7-5-1-1, DT-7-5-1-2, DT-7-5-1-3 et DT-7-5-1-4 séparées par un '_' : SIREN / SIREN_SIRET /
> SIREN_SIRET_Identifiant de routage / SIREN_Suffixe"
>
> The unique code of an addressing mesh: the values of DT-7-5-1-1 (SIREN), -2 (SIRET), -3 (routing code), -4 (suffix),
> joined by `_`; the four forms are SIREN, SIREN_SIRET, SIREN_SIRET_routing, SIREN_suffix.

Annexe 7 (règles de gestion), verbatim (re-read 2026-12-04 07:12Z):

> G1.115 (caractères autorisés dans un suffixe): "Les caractères autorisés sont : - Les chiffres - Les lettres
> (alphabet latin) sans accent, minuscules et majuscules - Les caractères spéciaux "-", "_","."" (digits, unaccented
> Latin letters in either case, `-`, `_`, `.`)
>
> G1.95 (caractères autorisés dans un identifiant de code routage): the same list without the full stop: "Les
> caractères spéciaux "-", "_"".
>
> G1.91: "Un SIRET est obligatoire lorsqu'un identifiant de routage est indiqué" (a SIRET is mandatory when a routing
> code is given)
>
> G1.93: "Un suffixe ne peut être indiqué lorsque le champ SIRET est renseigné. Le suffixe ne peut être apposé que s'il
> est associé à un champ SIREN renseigné" (a suffix field is never given together with a SIRET field; only with a SIREN)
>
> G1.83: "Un identifiant de routage doit être obligatoirement qualifié par le qualifiant 0224." (a routing code is
> qualified by 0224)
>
> G1.73 (lengths by ICD, "issus du référentiel ICD 6523"): "0002 : SIREN avec 9 caractères", "0009 : SIRET avec 14
> caractères", "0224 : code routage avec 100 caractères", "0238 : Matricule plateforme agréée ou PPF avec 4
> caractères" (and 0223, 0227, 0228, 0229, 0226).

Change log of the annexe: "Mise à jour de la longueur maximum des codes 0224 (50 --> 100) et 0225 (50 --> 130)"
(0224 at most 100 characters, 0225 at most 130). The change log also records, for a later release, "réduction du nombre
de codes à 9" for the code list 5305.

**Open point of Task 0: does a rule state that the SIRET in `SIREN_SIRET…` must begin with the SIREN?** Found, **G1.80**
("Correspondance SIREN / SIRET"), re-read on 2026-12-04 07:12Z (UTC) in Annexe 7 V1.9 of the v3.2 zip:

> "La racine du SIRET (9 premiers chiffres), quand il est renseigné sur un bloc en particulier, doit être identique au
> SIREN renseigné sur ce même bloc"
>
> The root of the SIRET (its first 9 digits), when given in a block, must be identical to the SIREN given in the same
> block.

The addressing identifier is built from the SIREN (DT-7-5-1-1) and SIRET (DT-7-5-1-2) of one directory block (Annexe 3
above), so G1.80 applies to the `SIREN_SIRET` and `SIREN_SIRET_routing` forms. Decision: quoted, so
`FR\AddressingIdentifier` **refuses a mismatch** (`INVALID_FORMAT`); the message carries no part of the input. This is a
structural rule between two parts of the value, not a check digit: the class stays **F**.

Existence or activity of a SIREN, SIRET or routing code is an annuaire lookup, an adapter's job. The SIREN / SIRET
check digits are not enforced (as in `vo-organisations`, where the algorithm is not confirmed from an official text).

Outcome: `FR\AddressingIdentifier` **F** (Peppol 0225): `SIREN` | `SIREN_SIRET` | `SIREN_SIRET_routing` |
`SIREN_suffix`, suffix `[0-9A-Za-z._-]` (G1.115), routing `[0-9A-Za-z_-]` (G1.95), total at most 130, SIRET root equal
to the SIREN (G1.80), routing needs a SIRET (G1.91), a suffix field never with a SIRET field (G1.93). `FR\RoutingCode` **F** (ICD
0224): 1 to 100 of `[0-9A-Za-z_-]`.

Controller ruling (2026-12-04 UTC, owner rule: never refuse a still-valid value): the part after `SIREN_` is a SIRET or
routing form only when it matches `[0-9]{14}(?:_[0-9A-Za-z_-]{1,100})?` in full; anything else within the G1.115
charset is a suffix (so `S_<14 digits>_a.b` and `S_<14 digits>_` are suffixes), and G1.80 applies only to values
classified as SIRET or routing. Cost: a suffix that is literally 14 digits, or 14 digits, `_` and routing-charset text,
with a different 9-digit root, is read as a SIRET form and refused.

## EN 16931 code lists and VATEX

European Commission, DIGITAL, *Registry of supporting artefacts to implement EN16931*, status reached,
<https://ec.europa.eu/digital-building-blocks/sites/display/DIGITAL/Registry+of+supporting+artefacts+to+implement+EN16931>.
The registry page, read in the window and again on 2026-12-04 07:12Z (UTC):

> "EN16931 code lists values v18 – used from 2026-11-15"; genericodes of 2026-11-15; EAS code list version 17.0; VATEX
> code list version 9.0 ("15/11/26 | Published: 12/10/26"); EAS: "New versions of the code list will be published on a
> regular 6-month cycle."; BT-121 "VAT exemption reason code".
>
> The values of the lists used by EN 16931 change on a six-monthly cycle (spring, autumn).

Counts in v18: UNTDID 1001 subset 62 codes, 4461 = 84, 5305 subset = 9 (`S Z E AE K G O L M`), VATEX = 106, EAS = 103,
ICD = 246 ("Added 0249, 0250, 0251"). 5305 had more codes in earlier versions (for example `B`), so an archived invoice
can carry a code that is no longer listed: **a delisted code is never refused**. EAS is the ICD codes plus
`AN AQ AS AU EM`.

### Licence and terms

- Commission legal notice, <https://commission.europa.eu/legal-notice_en> (read 2026-12-04 07:13Z, UTC): "Unless
  otherwise indicated (e.g. in individual copyright notices), content owned by the EU on this website is licensed under
  the Creative Commons Attribution 4.0 International (CC BY 4.0) licence. This means that reuse is allowed, provided
  appropriate credit is given and changes are indicated. You may be required to clear additional rights if a specific
  content depicts identifiable private individuals or includes third-party works. To use or reproduce content that is
  not owned by the EU, you may need to seek permission directly from the rightholders."
- UNTDID 1001, 4461 and UNCL 5305 names are UN material. UNECE copyright notice (Internet Archive copy of
  `unece.org/copyright-notice`, 2025-09-03): "All rights reserved ... without permission". ICD and EAS names belong to the
  scheme owners.
  **The UNECE notice was carried over from the research notes and was not re-read in the read window or afterwards**;
  it is quoted from those notes, not confirmed against the archive copy. The decision not to bundle UN lists does not
  depend on it: the values are not needed for the format-only classes.
- Consequence: bundle **code values only**. VATEX codes are EU-owned: bundled with attribution (CC BY 4.0, source,
  version, changes stated) in the package docs. 1001 / 4461 / 5305 and EAS / ICD code values are bare facts but carry
  **no UN or ICD descriptions**; per the controller ruling above no list is bundled and no `isListed…()` exists for
  1001, 4461 and 5305, only a few constants quoted in EN 16931 usage.

### VATEX v9.0 genericode (re-read, data only)

Fetched on 2026-12-04 07:12Z (UTC) and read as data (XML text, nothing executed):

| Fact | Value |
|---|---|
| Registry page | the EC registry page above (VATEX line: "15/11/26 \| Published: 12/10/26 \| VATEX code list - version 9.0 (latest version)") |
| Archive | `digital-genericodes-2026-11-15.zip` (71 693 bytes, SHA-256 `679f7bd6b4656b0dc5da2566b79449e0269e7e4fd01394136d0fbd5c11f5d796`), <https://ec.europa.eu/digital-building-blocks/sites/download/attachments/467108974/digital-genericodes-2026-11-15.zip?version=1&modificationDate=1793009563110&api=v2> |
| Attachment modification date | 2026-10-26 10:12:43Z (UTC) |
| File inside | `VATEX.gc` (36 601 bytes, SHA-256 `52a53b9df0b83eaa08a47b339af64b80b5f32e9715c20e96a2348226c6f34aee`) |
| Identification | `ShortName` VATEX, `Version` 2026-11-15, `CanonicalUri` `urn:cef.eu:names:identifier:VATEX`, `CanonicalVersionUri` `urn:cef.eu:names:identifier:VATEX-2026-11-15`; header: "This is a Digital Building Blocks for Europe Code List. This file was automatically generated. Do NOT edit!" |
| Columns | `Code` ("Unique code"), `Name` ("Meaning of the code"), `Remark` (optional); key `CodeKey` on `Code` |
| Publication | version 9.0 published 2026-10-12 (registry: "Published: 12/10/26"), in use from 2026-11-15 |
| Rows | **106** (106 distinct codes): `VATEX-EU-` 62, `VATEX-FR-` 26, `VATEX-ES-` 18 |
| Longest code | `VATEX-FR-298SEXDECIESA`, **22 characters** |
| Shape | every code matches `VATEX-[A-Z]{2}-[A-Z0-9/-]+`; one code contains a slash: `VATEX-ES-IVA23/24` |

Task 7 transcribes the code values (only the `Code` column, no names or remarks) from `VATEX.gc` of this archive; the
file is not copied into the package. The column is `Code` in the file, not `code`.

Outcomes:

- `En16931\VatExemptionReasonCode`: **F** `VATEX-` + 2-letter area + `-` + 1 to 55 characters of `[A-Z0-9/._-]`, 64 in total
  (controller ruling, 2026-12-04 UTC: a future VATEX code must keep working; the longest in v9.0 is 22, so 64 is a storage bound, not a rule of the list); `isListed(): bool` is
  report only against the bundled v9.0 values and says so in its version stamp.
- `En16931\InvoiceTypeCode` (1001): **F** 1 to 3 digits; constants for the common codes only (380, 381, 384, 389, 326
  and the like).
- `En16931\PaymentMeansCode` (4461): **F** 1 to 3 alphanumerics; constants for the common codes only (30, 31, 48, 49,
  58, 59).
- `En16931\VatCategoryCode` (5305): **F** 1 to 2 upper-case letters; constants for the 9 codes `S Z E AE K G O L M`.
- `En16931\ElectronicAddress`: **F** EAS scheme (`\d{4}` or two ASCII letters) + non-empty identifier; delegates
  nothing. **Controller rulings, 2026-12-04 UTC (no quoted source; EN 16931 gives BT-34 / BT-49 no character set or
  length):** (1) the identifier is 1 to 254 **characters** of valid UTF-8 with no control character (`\p{Cc}`); the 254
  is a storage bound so a Doctrine column can be sized, and widening it later is a minor change; nothing else is refused
  (no-break space, zero-width joiner, private use and inner spaces are accepted); surrounding ASCII white space is
  trimmed; (2) the scheme is accepted in any case and stored upper-case, a wider accept than the upper-case EAS list
  (`AN AQ AS AU EM`) strictly needs; (3) `MAX_LENGTH` 259 counts characters (scheme, colon, 254), not bytes.

## Format only

| Class | Why |
|---|---|
| `Peppol\ParticipantIdentifier` | scheme list is dynamic and carries no stated licence; per-scheme checks are the issuer packages' |
| `Peppol\SchemeCode` | ICD list is paid / unlicensed; Peppol 99xx extends it |
| `En16931\ElectronicAddress` | EAS values change every six months; a table would refuse new codes |
| `DE\Geba` | no check digit for the W-IdNr in the KoSIT text |
| `IT\CodiceDestinatario` | no check; existence in IPA / SdI is an online lookup |
| `FR\AddressingIdentifier` | SIREN / SIRET check digits not confirmed from an official text (as `vo-organisations`); G1.80 is a structural rule, enforced |
| `FR\RoutingCode` | annuaire existence is an online lookup |
| `En16931\InvoiceTypeCode`, `PaymentMeansCode`, `VatCategoryCode` | UN material, no bundled list; 5305 shrank to 9 codes, so a delisted code must stay valid |
| `En16931\VatExemptionReasonCode` | list is EU-owned and bundled, but it changes every six months: the check is report only |
| `PL\KsefNumber` 36-character form | the KSeF 1.0 form has no official CRC text |

Report only (R): `DE\LeitwegId::hasValidCheckDigit()` and `En16931\VatExemptionReasonCode::isListed()`.

## Left out

- **KSeF "identyfikator zbiorczy"**: 35 characters, structure only as an image; payment-title use starts 2027-01-01.
- **NL OIN (0190)**: Peppol row only ("20 digits", "No check digit", relaying Logius); the Logius text was not read.
  **Not confirmed.**
- **ES DIR3 (FACe)**: the MINHAP technical note (2013-01) was reached but holds no code structure; the 9-character
  structure appears only in secondary sources. **Not confirmed.**
  <https://administracionelectronica.gob.es/pae_Home/va/dam/jcr:4bf1a953-60be-4883-b667-2ba2bdbbd4eb/2013-01_nota_tecnica_OBSAE_DIR3.pdf>
- **AT ERB / 9915 AT:GOV / 9919 AT:KUR**: Peppol rows only (`[A-Z][A-Z0-9]*`; "letter, number x3, letter, number x3,
  letter"); no BMF or ERB text read. **Not confirmed.**
- **BE 0208 KBO / 9925 VAT**: Peppol row 0208 ("Check digit: mod97", cites python-stdnum, not issuer text); the
  socialsecurity.be glossary ("Het eerste cijfer is 0.") is outdated against the Peppol pattern `[01][0-9]{9}`;
  einvoice.belgium.be had no 0208 / 9925 text and efactuur.belgium.be was blocked by the proxy. No Belgian class: use
  `Peppol\ParticipantIdentifier` together with `vo-organisations` (`EU\VatNumber`, BE check report only).
- **Peppol and ICD scheme tables**: no stated licence for the data; dynamic. Not bundled.
- **UNTDID 1001 / 4461 / UNCL 5305 lists and descriptions**: UN material, all rights reserved. Not bundled.
- **Per-scheme check digits** (SIREN / SIRET Luhn, KBO mod 97, NIP): belong to `vo-organisations` / `vo-gs1`.
- **Online checks**: annuaire PPF, IPA, SdI, KSeF API, Peppol SML / SMP lookups. I/O, an adapter's job.
- **BE-specific, NL, ES, AT national address classes**: see the not-confirmed rows above; a class waits for an official
  structure text.
