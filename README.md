# Public holidays

![CI](https://github.com/kerimkuric/web-lab13-holidays/actions/workflows/ci.yml/badge.svg)

Choose a country and a year and see its public holidays, how many fall on a weekend and which one is next.
The page calls our own endpoint, `/api/holidays.php?country=BA&year=2027`, and the backend gets the data
from the [Nager.Date](https://date.nager.at/) public API (no key needed).

## Run it locally

```bash
composer install
php -S localhost:8000 -t public      # open http://localhost:8000
vendor/bin/phpunit                   # the unit tests
```
