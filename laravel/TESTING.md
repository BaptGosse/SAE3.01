# Testing Documentation
## Raid Management API - How to Run Tests

This document provides practical instructions for running the automated test suite for the Raid Management API.

---

## Prerequisites

Before running tests, ensure you have:

- **PHP 8.3.6 or higher** installed
- **Composer** dependencies installed (`composer install`)
- **Database** configured (SQLite is used automatically for testing)
- **Environment** properly set up

---

## Quick Start

### Run All Tests

To execute the entire test suite (64 tests):

```bash
php artisan test
```

**Expected output:**
```
PASS  Tests\Feature\Api\Auth\AuthApiTest
✓ can register user with valid data
✓ validates required fields when registering
✓ validates duplicate email when registering
...

Tests:    64 passed (64 assertions)
Duration: 5.23s
```

---

## Running Specific Test Suites

### Run Tests by Module

Execute tests for a specific API module:

```bash
# Authentication tests (13 tests)
php artisan test --filter=AuthApiTest

# Raid API tests (11 tests)
php artisan test --filter=RaidApiTest

# Race API tests (12 tests)
php artisan test --filter=RaceApiTest

# Team API tests (11 tests)
php artisan test --filter=TeamApiTest

# Club API tests (17 tests)
php artisan test --filter=ClubApiTest
```

### Run Tests by File

Execute all tests in a specific test file:

```bash
php artisan test tests/Feature/Api/RaidApiTest.php
php artisan test tests/Feature/Api/Auth/AuthApiTest.php
```

### Run Individual Test

Execute a single test by name:

```bash
php artisan test --filter=test_can_list_raids
php artisan test --filter=test_can_create_raid_when_authenticated
php artisan test --filter=test_validates_required_fields_when_registering
```

---

## Test Output Options

### Verbose Output

Get detailed information about each test:

```bash
php artisan test --verbose
```

### Compact Output

Show only failures and summary:

```bash
php artisan test --compact
```

### Stop on Failure

Stop test execution at the first failure:

```bash
php artisan test --stop-on-failure
```

---

## Test Coverage

### Generate Coverage Report

To see which parts of your code are covered by tests:

```bash
php artisan test --coverage
```

**Example output:**
```
Tests:    64 passed
Coverage: 85.3%
```

### Detailed Coverage Report

Generate a detailed HTML coverage report:

```bash
php artisan test --coverage-html coverage-report
```

Then open `coverage-report/index.html` in your browser.

---

## Running Tests in Parallel

For faster execution on multi-core systems:

```bash
php artisan test --parallel
```

**Note:** Requires the `brianium/paratest` package.

---

## Test Database

### How Test Database Works

- Tests use **SQLite in-memory database** by default
- Each test starts with a **fresh database**
- All database changes are **automatically rolled back** after each test
- Your **production and development databases are NOT affected**

### Configuration

Test database configuration is in `.env.testing`:

```env
DB_CONNECTION=sqlite
DB_DATABASE=:memory:
```

### Manual Database Reset

If needed, you can manually reset the test database:

```bash
php artisan migrate:fresh --env=testing
```

---

## Test Files Location

All test files are located in the `tests/` directory:

```
tests/
├── Feature/
│   └── Api/
│       ├── Auth/
│       │   └── AuthApiTest.php          (13 tests)
│       ├── RaidApiTest.php              (11 tests)
│       ├── RaceApiTest.php              (12 tests)
│       ├── TeamApiTest.php              (11 tests)
│       └── ClubApiTest.php              (17 tests)
└── Unit/
    └── (unit tests here)
```

**Total: 64 API integration tests**

---

## Understanding Test Results

### Successful Test Run

```
PASS  Tests\Feature\Api\RaidApiTest
✓ can list raids                          0.15s
✓ can show raid                           0.12s
✓ can create raid when authenticated      0.18s

Tests:    3 passed (12 assertions)
Duration: 0.45s
```

### Failed Test

```
FAIL  Tests\Feature\Api\RaidApiTest
✓ can list raids                          0.15s
✗ can create raid when authenticated      0.18s
  ├ Failed asserting that 401 matches expected 201
  └ Response status code [401] does not match expected [201]

Tests:    1 failed, 2 passed (11 assertions)
Duration: 0.45s
```

---

## Common Test Scenarios

### Test Authentication

```bash
# Test user registration
php artisan test --filter=test_can_register_user_with_valid_data

# Test user login
php artisan test --filter=test_can_login_with_valid_credentials

# Test protected routes
php artisan test --filter=test_cannot_create_raid_when_unauthenticated
```

### Test CRUD Operations

```bash
# Test listing resources
php artisan test --filter=test_can_list

# Test creating resources
php artisan test --filter=test_can_create

# Test updating resources
php artisan test --filter=test_can_update

# Test deleting resources
php artisan test --filter=test_can_delete
```

### Test Validation

```bash
# Test required field validation
php artisan test --filter=test_validates_required_fields

# Test business logic validation
php artisan test --filter=test_validates_date_constraints
```

---

## Debugging Failed Tests

### Get More Information

When a test fails, use `--verbose` to see detailed output:

```bash
php artisan test --filter=failing_test_name --verbose
```

### Use dd() in Tests

Add `dd()` (dump and die) to inspect data during test execution:

```php
public function test_example()
{
    $response = $this->getJson('/api/v1/raids');
    dd($response->json()); // Dumps the response data
}
```

### Check Database State

Use `dd()` to inspect database state:

```php
public function test_example()
{
    $raid = Raid::factory()->create();
    dd(Raid::all()); // Dumps all raids in test database
}
```

---

## Continuous Integration

### Running Tests in CI/CD

Example GitHub Actions workflow:

```yaml
name: Tests

on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v2
      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.3'
      - name: Install Dependencies
        run: composer install
      - name: Run Tests
        run: php artisan test
```

### Running Tests Before Commits

Add to your Git pre-commit hook (`.git/hooks/pre-commit`):

```bash
#!/bin/sh
php artisan test
```

---

## Test Performance

### Measure Test Execution Time

```bash
time php artisan test
```

### Profile Slow Tests

Identify slow tests:

```bash
php artisan test --profile
```

**Output:**
```
Top 10 slowest tests:
1. 0.45s  AuthApiTest::test_can_register_user_with_valid_data
2. 0.32s  RaidApiTest::test_can_create_raid_when_authenticated
...
```

---

## Best Practices

### Before Committing Code

Always run the test suite before committing:

```bash
php artisan test
```

### Before Deploying

Run full test suite with coverage:

```bash
php artisan test --coverage
```

### After Modifying API Endpoints

Run relevant test suite:

```bash
# After modifying raid endpoints
php artisan test --filter=RaidApiTest

# After modifying authentication
php artisan test --filter=AuthApiTest
```

---

## Troubleshooting

### Tests Failing Due to Database Issues

Reset the test database:

```bash
php artisan migrate:fresh --env=testing --seed
php artisan test
```

### Tests Failing Due to Cache

Clear application cache:

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan test
```

### Permission Issues

Ensure storage directories are writable:

```bash
chmod -R 775 storage bootstrap/cache
```

---

## Test Statistics

**Current Test Suite:**

| Module | Test File | Tests | Status |
|--------|-----------|-------|--------|
| Authentication | AuthApiTest.php | 13 | ✅ Ready |
| Raids | RaidApiTest.php | 11 | ✅ Ready |
| Races | RaceApiTest.php | 12 | ✅ Ready |
| Teams | TeamApiTest.php | 11 | ✅ Ready |
| Clubs | ClubApiTest.php | 17 | ✅ Ready |
| **Total** | **5 files** | **64** | **✅ Complete** |

---

## Additional Resources

### Laravel Testing Documentation

- [Laravel Testing Guide](https://laravel.com/docs/12.x/testing)
- [HTTP Tests](https://laravel.com/docs/12.x/http-tests)
- [Database Testing](https://laravel.com/docs/12.x/database-testing)

### PHPUnit Documentation

- [PHPUnit Manual](https://phpunit.de/manual/current/en/index.html)
- [Assertions](https://phpunit.de/manual/current/en/assertions.html)

### API Testing

- [Laravel Sanctum](https://laravel.com/docs/12.x/sanctum)
- [Testing APIs](https://laravel.com/docs/12.x/http-tests#testing-json-apis)

---

## Summary Commands

```bash
# Run all tests
php artisan test

# Run tests with coverage
php artisan test --coverage

# Run specific module
php artisan test --filter=RaidApiTest

# Run verbose mode
php artisan test --verbose

# Stop on first failure
php artisan test --stop-on-failure

# Run in parallel (faster)
php artisan test --parallel
```

---

**Last Updated:** 2026-01-09
**Test Suite Version:** 1.0.0
**Total Tests:** 64
