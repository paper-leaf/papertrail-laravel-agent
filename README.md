# PaperTrail Laravel Agent

Connects a Laravel (or Lumen) application to PaperTrail. It exposes a small, token-protected API that PaperTrail calls to read the application's PHP and framework versions and its Composer dependencies.

## Requirements

- PHP 8.2+ (tested up to 8.6; PHP 8.6 needs Laravel 13)
- Laravel 10–13. Lumen 10–11 is intended to work but isn't covered by the test suite.

## Installation

```bash
composer require paper-leaf/papertrail-agent
```

Laravel discovers the service provider automatically. On Lumen, register it in `bootstrap/app.php`:

```php
$app->register(PaperLeaf\PaperTrailAgent\Providers\PaperTrailAgentServiceProvider::class);
```

## Configuration

Set the token PaperTrail will send, in `.env`:

```dotenv
PAPERTRAIL_TOKEN=a-long-random-secret
```

Until a token is set, every endpoint answers `401`.

To change the route prefix or other settings, publish the config (Laravel only):

```bash
php artisan vendor:publish --tag=papertrail-agent-config
```

## Endpoints

Every request must send the token in a `PaperTrail-Token` header. With the default config the routes are:

| Method | Path | Returns |
|---|---|---|
| GET | `/api/v1/papertrail/agent/status` | `{"status": "ok", "agent": "papertrail-laravel"}`: a connection check |
| GET | `/api/v1/papertrail/agent/overview` | App name, PHP version, Laravel version, and the installed versions of Filament, Livewire and Statamic |
| GET | `/api/v1/papertrail/agent/dependencies` | Every package in the app's `require` and `require-dev`, with its installed version |

On Laravel the routes are limited to 30 requests a minute. Lumen has no built-in throttle middleware, so there they are not rate limited.

Package data is read from the app's `composer.json` and `vendor/composer/installed.json`.

## Development

```bash
composer install
composer test
```

The tests use [Orchestra Testbench](https://github.com/orchestral/testbench) and read packages from a fake application in `tests/Fixtures/app`.
