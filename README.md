<p align="center">
    <a href="https://rapira.rs"><picture>
        <source media="(prefers-color-scheme: dark)" srcset="https://raw.githubusercontent.com/rapira-rs/.github/main/resources/logo-bg-dark.svg">
        <img alt="Rapira" src="https://raw.githubusercontent.com/rapira-rs/.github/main/resources/logo-bg-light.svg" style="width: 4in; display: block">
    </picture></a>
</p>

<p align="center">Laravel bridge for the Rapira application server</p>

<div align="center">

[![Documentation](https://img.shields.io/badge/Documentation-blue?style=for-the-badge&logo=gitbook&logoColor=white)](https://rapira.rs/docs/frameworks/laravel/)
[![Sponsor](https://img.shields.io/static/v1?style=for-the-badge&label=&message=Sponsor&logo=githubsponsors&logoColor=white&color=%23EA4AAA)](https://rapira.rs/sponsor/)

[![Psalm Level](https://shepherd.dev/github/rapira-rs/laravel/level.svg)](https://shepherd.dev/github/rapira-rs/laravel)
[![Type Coverage](https://shepherd.dev/github/rapira-rs/laravel/coverage.svg)](https://shepherd.dev/github/rapira-rs/laravel)
[![Codecov](https://codecov.io/gh/rapira-rs/laravel/branch/1.x/graph/badge.svg)](https://app.codecov.io/gh/rapira-rs/laravel/tree/1.x)

</div>

<br />

## About

Runs a Laravel application under [Rapira](https://rapira.rs/) in every run mode from one entry script:

- **classic** — one request per script run, the same lifecycle as Laravel's own `public/index.php`.
- **worker** — the application stays resident on [Laravel Octane](https://laravel.com/docs/octane); requests arrive through the superglobals.
- **dispatcher** — the application stays resident on Laravel Octane; requests arrive as `Rapira\Http\Exchange` units and responses are written back into them.

## Install

```bash
composer require rapira/laravel
```

[![PHP](https://img.shields.io/packagist/php-v/rapira/laravel.svg?style=flat-square&logo=php)](https://packagist.org/packages/rapira/laravel)
[![Latest Version on Packagist](https://img.shields.io/packagist/v/rapira/laravel.svg?style=flat-square&logo=packagist)](https://packagist.org/packages/rapira/laravel)
[![License](https://img.shields.io/packagist/l/rapira/laravel.svg?style=flat-square)](LICENSE.md)
[![Total Downloads](https://img.shields.io/packagist/dt/rapira/laravel.svg?style=flat-square)](https://packagist.org/packages/rapira/laravel/stats)

## Usage

The `rapira` server binary is installed separately: get it from the [download page](https://rapira.rs/download).

Publish the entry script and a starter server config into the project root:

```bash
php artisan vendor:publish --tag=rapira
```

`worker.php`:

```php
use Rapira\Laravel\Runner;

require __DIR__ . '/vendor/autoload.php';

(new Runner(__DIR__))->run();
```

`rapira.toml` — pick the mode in `[http.pool]`, the entry script stays the same:

```toml
[http]
listen = "127.0.0.1:8000"
middleware = ["static"]

[http.static]
root = "public"

[http.pool]
entrypoint = "worker.php"
mode = "dispatcher" # or "worker", "classic"
```

Start the server:

```bash
rapira serve rapira.toml
```
