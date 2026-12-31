<?php
namespace App;

/**
 * The only class that talks to the outside world. Nager.Date needs no API key.
 */
class NagerDateClient
{
    private const URL = 'https://date.nager.at/api/v3/PublicHolidays';

    public function publicHolidays(int $year, string $countryCode): array
    {
        $url = self::URL . '/' . $year . '/' . rawurlencode($countryCode);
        $context = stream_context_create(['http' => ['timeout' => 8]]);
        $body = @file_get_contents($url, false, $context);   // false also for a 4xx/5xx answer
        if ($body === false) {
            throw new \RuntimeException('The holidays API cannot be reached.');
        }
        $data = json_decode($body, true);
        if (!is_array($data)) {
            throw new \RuntimeException('The holidays API sent no JSON.');
        }
        return $data;
    }
}
