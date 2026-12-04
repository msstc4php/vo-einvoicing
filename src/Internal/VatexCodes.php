<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Internal;

/**
 * The VATEX code values of version 9.0, used only to report whether a code is listed.
 *
 * Source: European Commission, DIGITAL, Registry of supporting artefacts to implement EN16931, VATEX code list version
 * 9.0, published 2026-10-12 (UTC), in use from 2026-11-15 (UTC),
 * https://ec.europa.eu/digital-building-blocks/sites/display/DIGITAL/Registry+of+supporting+artefacts+to+implement+EN16931
 * Genericode file: VATEX.gc in digital-genericodes-2026-11-15.zip.
 * (c) European Union. Licence: CC BY 4.0, https://creativecommons.org/licenses/by/4.0/.
 * Change made: code values only, names and descriptions omitted.
 *
 * @internal
 */
final class VatexCodes
{
    public const string VERSION = '9.0';

    /** @var array<string, true> */
    public const array VALUES = [
        'VATEX-EU-79-C' => true,
        'VATEX-EU-132' => true,
        'VATEX-EU-132-1A' => true,
        'VATEX-EU-132-1B' => true,
        'VATEX-EU-132-1C' => true,
        'VATEX-EU-132-1D' => true,
        'VATEX-EU-132-1E' => true,
        'VATEX-EU-132-1F' => true,
        'VATEX-EU-132-1G' => true,
        'VATEX-EU-132-1H' => true,
        'VATEX-EU-132-1I' => true,
        'VATEX-EU-132-1J' => true,
        'VATEX-EU-132-1K' => true,
        'VATEX-EU-132-1L' => true,
        'VATEX-EU-132-1M' => true,
        'VATEX-EU-132-1N' => true,
        'VATEX-EU-132-1O' => true,
        'VATEX-EU-132-1P' => true,
        'VATEX-EU-132-1Q' => true,
        'VATEX-EU-135-1' => true,
        'VATEX-EU-143' => true,
        'VATEX-EU-143-1A' => true,
        'VATEX-EU-143-1B' => true,
        'VATEX-EU-143-1C' => true,
        'VATEX-EU-143-1D' => true,
        'VATEX-EU-143-1E' => true,
        'VATEX-EU-143-1F' => true,
        'VATEX-EU-143-1FA' => true,
        'VATEX-EU-143-1G' => true,
        'VATEX-EU-143-1H' => true,
        'VATEX-EU-143-1I' => true,
        'VATEX-EU-143-1J' => true,
        'VATEX-EU-143-1K' => true,
        'VATEX-EU-143-1L' => true,
        'VATEX-EU-144' => true,
        'VATEX-EU-146-1E' => true,
        'VATEX-EU-148' => true,
        'VATEX-EU-148-A' => true,
        'VATEX-EU-148-B' => true,
        'VATEX-EU-148-C' => true,
        'VATEX-EU-148-D' => true,
        'VATEX-EU-148-E' => true,
        'VATEX-EU-148-F' => true,
        'VATEX-EU-148-G' => true,
        'VATEX-EU-151' => true,
        'VATEX-EU-151-1A' => true,
        'VATEX-EU-151-1AA' => true,
        'VATEX-EU-151-1B' => true,
        'VATEX-EU-151-1C' => true,
        'VATEX-EU-151-1D' => true,
        'VATEX-EU-151-1E' => true,
        'VATEX-EU-153' => true,
        'VATEX-EU-159' => true,
        'VATEX-EU-309' => true,
        'VATEX-EU-AE' => true,
        'VATEX-EU-D' => true,
        'VATEX-EU-F' => true,
        'VATEX-EU-G' => true,
        'VATEX-EU-I' => true,
        'VATEX-EU-IC' => true,
        'VATEX-EU-J' => true,
        'VATEX-EU-O' => true,
        'VATEX-FR-FRANCHISE' => true,
        'VATEX-FR-CNWVAT' => true,
        'VATEX-FR-CGI261-1' => true,
        'VATEX-FR-CGI261-2' => true,
        'VATEX-FR-CGI261-3' => true,
        'VATEX-FR-CGI261-4' => true,
        'VATEX-FR-CGI261-5' => true,
        'VATEX-FR-CGI261-7' => true,
        'VATEX-FR-CGI261-8' => true,
        'VATEX-FR-CGI261A' => true,
        'VATEX-FR-CGI261B' => true,
        'VATEX-FR-CGI261C-1' => true,
        'VATEX-FR-CGI261C-2' => true,
        'VATEX-FR-CGI261C-3' => true,
        'VATEX-FR-CGI261D-1' => true,
        'VATEX-FR-CGI261D-1BIS' => true,
        'VATEX-FR-CGI261D-2' => true,
        'VATEX-FR-CGI261D-3' => true,
        'VATEX-FR-CGI261D-4' => true,
        'VATEX-FR-CGI261E-1' => true,
        'VATEX-FR-CGI261E-2' => true,
        'VATEX-FR-CGI277A' => true,
        'VATEX-FR-CGI275' => true,
        'VATEX-FR-298SEXDECIESA' => true,
        'VATEX-FR-CGI295' => true,
        'VATEX-FR-AE' => true,
        'VATEX-ES-N1' => true,
        'VATEX-ES-N2' => true,
        'VATEX-ES-IVA20' => true,
        'VATEX-ES-IVA21' => true,
        'VATEX-ES-IVA22' => true,
        'VATEX-ES-IVA23/24' => true,
        'VATEX-ES-IVA25' => true,
        'VATEX-ES-IVA140BIS' => true,
        'VATEX-ES-OTROS' => true,
        'VATEX-ES-IGIC1TR' => true,
        'VATEX-ES-IGIC11' => true,
        'VATEX-ES-IGIC12' => true,
        'VATEX-ES-IGIC13' => true,
        'VATEX-ES-IGIC25' => true,
        'VATEX-ES-IGIC47' => true,
        'VATEX-ES-IGIC90' => true,
        'VATEX-ES-IPSI7' => true,
        'VATEX-ES-IPSI8' => true,
    ];

    private function __construct()
    {
    }

    public static function contains(string $code): bool
    {
        return isset(self::VALUES[$code]);
    }
}
