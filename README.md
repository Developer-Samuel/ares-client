# 🔍 ARES Client

[![PHP](https://img.shields.io/badge/PHP-^8.2-777BB4?logo=php)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green)](LICENSE)

PHP client for the Czech [ARES](https://ares.gov.cz) (Administrative Register of Economic Subjects) API. Provides a simple facade and CLI tool for looking up company information by IČO.

---

## Requirements

- PHP `^8.2`

---

## Installation

```bash
composer require developer-samuel/ares-client
```

---

## PHP Usage

```php
use DeveloperSamuel\AresClient\Facade\Company;

// Get full company data
$company = Company::get(60193336);

// Get specific data
$address      = Company::getAddress(60193336);
$location     = Company::getLocation(60193336);
$registration = Company::getRegistration(60193336);
$delivery     = Company::getDeliveryAddress(60193336);
```

---

## CLI Usage

```bash
# Show help
php vendor/bin/ares --help
php vendor/bin/ares -h

# Show version
php vendor/bin/ares --version
php vendor/bin/ares -v

# Get full company info
php vendor/bin/ares 60193336

# Get specific section
php vendor/bin/ares 60193336 --company
php vendor/bin/ares 60193336 --address
php vendor/bin/ares 60193336 --location
php vendor/bin/ares 60193336 --registration
php vendor/bin/ares 60193336 --delivery
```

---

## Available Filters

| Filter           | Description                        |
|------------------|------------------------------------|
| `--company`      | Company name, IČO, DIČ and dates   |
| `--address`      | Registered address                 |
| `--location`     | State, region, district, village   |
| `--registration` | Registration status                |
| `--delivery`     | Delivery address                   |