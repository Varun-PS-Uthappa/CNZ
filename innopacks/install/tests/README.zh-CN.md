# CodeNish  Installer Tests

This directory contains test cases for the CodeNish installer.

## Directory Structure

```
tests/
├── Database/ # Database-related tests
├── Environment/ # Environment check-related tests
├── InstallerTest.php # Main installer test
└── TestCase.php # Test base class
```

## Test Contents

### 1. Installer Test (InstallerTest.php)

- MySQL Installation Test
- Database Connection Test
- Configuration Generation Test
- Environment Check Test

- SQLite Installation Test
- Database Connection Test
- Configuration Generation Test
- Environment Check Test

- Invalid Data Test
- Invalid Database Configuration Test
- Invalid Administrator Information Test

- Installation Status Check
- Installation Status Detection
- File System Operation Test

- Routing Test
- Installation Page Routing Test
- Home Page Routing Test

### 2. Database Test (Database/)

- MySQL Database Test
- SQLite Database Test

### 3. Environment Check Tests (Environment/)

- PHP Version Check
- Required Extension Check
- Directory Permission Check

## Run Tests

### Run All Tests

```bash
php artisan test innopacks/install/tests
```

### Run a Specific Test File

```bash
php artisan test innopacks/install/tests/InstallerTest.php
```

### Run a Specific Test Method

```bash
php artisan test --filter test_can_install_with_my_sql innopacks/install/tests/InstallerTest.php
```

### Test Environment Requirements

1. PHP Version Requirements
- PHP >= 8.0

2. Required PHP Extensions
- PDO
- PDO_MySQL
- PDO_SQLite
- OpenSSL
- Mbstring
- Tokenizer
- XML
- Ctype
- JSON

3. Directory Permissions
- Writable storage/ directory
- Writable bootstrap/cache/ directory
- Writable .env file

## Notes

1. Tests use mock objects and do not modify the database.
2. Temporary files and directories are created during testing.
3. Temporary files are automatically cleaned up after the test completes.
4. Ensure that the test environment is isolated from the production environment.

## Contribution Guidelines

1. When writing new tests, extend the `TestCase` class.
2. Test method names should clearly express the test's purpose.
3. Each test method should test only one functional point.
4. Use `@dataProvider` for data-driven testing.
5. Maintain readability and maintainability of test code.
