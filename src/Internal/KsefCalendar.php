<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Internal;

use DateTimeImmutable;
use DateTimeZone;

/**
 * The calendar check of the KSeF number date: the OpenAPI pattern bounds the month and day separately, so a day such
 * as 30 February still needs a real-date test.
 *
 * @internal
 */
final class KsefCalendar
{
    private function __construct()
    {
    }

    public static function isDate(string $yyyymmdd): bool
    {
        $date = DateTimeImmutable::createFromFormat('!Ymd', $yyyymmdd, new DateTimeZone('UTC'));

        return $date !== false && $date->format('Ymd') === $yyyymmdd;
    }
}
