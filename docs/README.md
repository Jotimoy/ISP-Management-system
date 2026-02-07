# ISPManagement — Developer Notes

Quick commands

- Run the lightweight test suite (no PHPUnit required):

```bash
php tests/run_tests.php
```

- Start dev server (PHP built-in):

```bash
./run-dev.sh
```

What the tests do

- `tests/run_tests.php` runs a small `TestSuite` that performs model-level smoke tests inside DB transactions and rolls them back — safe for local development.

Next steps for CI

- To add CI, install `phpunit/phpunit` via Composer and convert the TestSuite into real PHPUnit test cases. Then add GitHub Actions or similar to run tests on push.
