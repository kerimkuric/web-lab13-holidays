# Public holidays

![CI](https://github.com/kerimkuric/web-lab13-holidays/actions/workflows/ci.yml/badge.svg)

**Live:** https://web-lab13-holidays-production-c52c57a3.up.railway.app

Choose a country and a year and see its public holidays, how many fall on a weekend and which one is next.
The page calls our own endpoint, `/api/holidays.php?country=BA&year=2027`, and the backend gets the data
from the [Nager.Date](https://date.nager.at/) public API (no key needed).

## Run it locally

```bash
composer install
php -S localhost:8000 -t public      # open http://localhost:8000
vendor/bin/phpunit                   # the unit tests
```

## How it is deployed

- GitHub Actions (`.github/workflows/ci.yml`) runs the tests on every push to `main` and on every pull request.
- Railway builds the `Dockerfile` and deploys `main` only after the CI checks are green (*Wait for CI*).
- [`/api/health.php`](https://web-lab13-holidays-production-c52c57a3.up.railway.app/api/health.php) shows which commit is live.

## Red run (not deployed)

[This run failed](https://github.com/kerimkuric/web-lab13-holidays/actions/runs/52984396647) because a test was broken
on purpose in commit `32c53f6`. Railway skipped that deployment and the previous commit stayed live.
