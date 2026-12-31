<?php
namespace Tests;

use App\Holidays;
use PHPUnit\Framework\TestCase;

class HolidaysTest extends TestCase
{
    public function test_summarize_keeps_only_what_the_page_needs(): void
    {
        $raw = [
            ['date' => '2027-01-01', 'localName' => 'Nova Godina', 'name' => "New Year's Day",
             'countryCode' => 'BA', 'global' => true, 'counties' => null, 'types' => ['Public']],
            ['date' => '2027-05-01', 'localName' => 'Praznik rada', 'name' => 'May Day',
             'countryCode' => 'BA', 'global' => false, 'counties' => ['BA-SRP'], 'types' => ['Public']],
        ];

        $this->assertSame([
            'country' => 'Bosnia and Herzegovina', 'year' => 2027, 'count' => 3, 'onWeekend' => 1,
            'holidays' => [
                ['date' => '2027-01-01', 'weekday' => 'Friday', 'weekend' => false,
                 'name' => "New Year's Day", 'localName' => 'Nova Godina', 'nationwide' => true],
                ['date' => '2027-05-01', 'weekday' => 'Saturday', 'weekend' => true,
                 'name' => 'May Day', 'localName' => 'Praznik rada', 'nationwide' => false],
            ],
        ], Holidays::summarize('Bosnia and Herzegovina', 2027, $raw));
    }

    public function test_summarize_of_an_empty_answer_has_no_holidays(): void
    {
        $result = Holidays::summarize('Croatia', 2027, []);

        $this->assertSame(0, $result['count']);
        $this->assertSame([], $result['holidays']);
    }

    public function test_summarize_skips_an_entry_without_a_date_and_fills_a_missing_local_name(): void
    {
        $result = Holidays::summarize('Croatia', 2027, [
            ['name' => 'No date'],
            ['date' => '2027-12-25', 'name' => 'Christmas Day'],
        ]);

        $this->assertSame(1, $result['count']);
        $this->assertSame('Christmas Day', $result['holidays'][0]['localName']);
    }

    public function test_next_finds_the_first_holiday_that_is_not_over(): void
    {
        $holidays = [
            ['date' => '2027-01-01', 'name' => "New Year's Day"],
            ['date' => '2027-05-01', 'name' => 'May Day'],
        ];

        $this->assertSame(['name' => 'May Day', 'date' => '2027-05-01', 'daysLeft' => 1],
            Holidays::next($holidays, '2027-04-30'));
        $this->assertSame(0, Holidays::next($holidays, '2027-01-01')['daysLeft']);
    }

    public function test_next_is_null_when_no_holiday_is_left(): void
    {
        $this->assertNull(Holidays::next([['date' => '2027-01-01', 'name' => 'X']], '2027-12-31'));
    }
}
