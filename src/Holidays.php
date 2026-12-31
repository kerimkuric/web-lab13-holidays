<?php
namespace App;

/**
 * Pure functions: no network, no clock – easy to test.
 */
class Holidays
{
    /** The countries the page offers. */
    public const COUNTRIES = [
        'BA' => 'Bosnia and Herzegovina',
        'HR' => 'Croatia',
        'RS' => 'Serbia',
        'ME' => 'Montenegro',
        'SI' => 'Slovenia',
        'MK' => 'North Macedonia',
        'AT' => 'Austria',
        'DE' => 'Germany',
        'IT' => 'Italy',
        'TR' => 'Turkey',
        'GB' => 'United Kingdom',
        'US' => 'United States',
    ];

    /** The raw Nager.Date answer -> only what the page needs. */
    public static function summarize(string $country, int $year, array $raw): array
    {
        $holidays = [];
        foreach ($raw as $item) {
            if (!is_array($item) || !isset($item['date'], $item['name'])) {
                continue;                              // skip an incomplete entry, keep the rest
            }
            $day = new \DateTimeImmutable($item['date']);
            $holidays[] = [
                'date'       => $item['date'],
                'weekday'    => $day->format('l'),
                'weekend'    => (int) $day->format('N') >= 6,
                'name'       => $item['name'],
                'localName'  => $item['localName'] ?? $item['name'],
                'nationwide' => $item['global'] ?? true,
            ];
        }
        return [
            'country'   => $country,
            'year'      => $year,
            'count'     => count($holidays),
            'onWeekend' => count(array_filter($holidays, fn (array $h) => $h['weekend'])),
            'holidays'  => $holidays,
        ];
    }

    /** The first holiday on or after $today (YYYY-MM-DD) with the days left, or null if none is left. */
    public static function next(array $holidays, string $today): ?array
    {
        foreach ($holidays as $holiday) {              // the API sorts them by date
            if ($holiday['date'] >= $today) {
                $days = (new \DateTimeImmutable($today))->diff(new \DateTimeImmutable($holiday['date']))->days;
                return ['name' => $holiday['name'], 'date' => $holiday['date'], 'daysLeft' => $days];
            }
        }
        return null;
    }
}
