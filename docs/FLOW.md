# Architecture & Data Flow

This document describes how `oc/world-countries-laravel` integrates with Laravel and delegates to the core `oc/world-countries` package.

## Overview

```mermaid
flowchart TB
    subgraph app [Your Laravel Application]
        Controller[Controllers / Jobs / Commands]
        FormRequest[Form Requests]
        FacadeCall["WorldCountries Facade"]
    end

    subgraph wrapper [oc/world-countries-laravel]
        SP[LaravelWorldCountriesServiceProvider]
        Bridge[WorldCountriesBridge]
        Facade[Facades/WorldCountries]
        Rules[CountryCodeRule / RegionCodeRule]
        Cmds[Artisan Commands]
        Helpers["collectCountries() / collectRegions()"]
        Config["config/world-countries.php"]
    end

    subgraph core [oc/world-countries]
        WC[WorldCountries]
        Repos[CountryRepository / RegionRepository]
        Data[Bundled JSON datasets]
    end

    SP -->|registers| WC
    SP -->|registers| Bridge
    Facade -->|resolves| Bridge
    Bridge -->|__call delegates| WC
    Bridge -->|collection methods| WC
    Config -->|cache settings| Bridge
    Controller -->|DI type-hint| WC
    FacadeCall --> Facade
    FormRequest --> Rules
    Rules -->|hasCountry / hasRegion| WC
    Cmds --> WC
    Helpers --> Bridge
    WC --> Repos
    Repos --> Data
```

## Core principle: core-plus-wrapper

| Layer | Package | Responsibility |
|-------|---------|----------------|
| Core | `oc/world-countries` | Data, repositories, DTOs, search, existence checks |
| Wrapper | `oc/world-countries-laravel` | Laravel bindings, facade, validation, collections, commands |

The wrapper **never** ships JSON datasets or reimplements business logic.

---

## 1. Installation & auto-discovery

```mermaid
sequenceDiagram
    participant Dev as Developer
    participant Composer as Composer
    participant Laravel as Laravel
    participant SP as LaravelWorldCountriesServiceProvider
    participant WC as WorldCountries

    Dev->>Composer: composer require oc/world-countries-laravel
    Composer->>Composer: Install oc/world-countries (dependency)
    Composer->>Laravel: Package discovery (extra.laravel)
    Laravel->>SP: Register service provider
    SP->>SP: mergeConfigFrom(world-countries.php)
    SP->>WC: Register singleton
    SP->>SP: Register WorldCountriesBridge singleton
    Note over Dev,WC: Ready to use — no manual setup
```

**What happens automatically:**

1. `oc/world-countries` is installed as a Composer dependency.
2. Laravel discovers `LaravelWorldCountriesServiceProvider` via `composer.json` → `extra.laravel.providers`.
3. The `WorldCountries` facade alias is registered via `extra.laravel.aliases`.
4. Default config is merged — publishing is optional.

---

## 2. Service provider bindings

```mermaid
flowchart LR
    subgraph container [Laravel Container]
        WC["WorldCountries::class<br/>(singleton)"]
        Bridge["WorldCountriesBridge::class<br/>(singleton)"]
    end

    WC -->|injected into| Bridge
```

| Binding | Class | Used by |
|---------|-------|---------|
| `Oc\WorldCountries\WorldCountries::class` | Core entry point | DI, validation rules, Artisan commands |
| `Oc\LaravelWorldCountries\Support\WorldCountriesBridge::class` | Facade accessor + collections | Facade, global helpers |

Both resolve to the **same underlying** `WorldCountries` instance inside the bridge.

---

## 3. Facade vs dependency injection

```mermaid
flowchart TB
    subgraph facadePath [Facade path]
        F["WorldCountries::country('PK')"]
        FB[WorldCountriesBridge]
        F --> FB
    end

    subgraph diPath [Dependency injection path]
        C[Controller / Service]
        WC[WorldCountries]
        C --> WC
    end

    FB -->|__call| WC
    FB -->|countriesCollection| WC
    FB -->|regionsCollection| WC
```

### When to use which

| Approach | Best for |
|----------|----------|
| **Facade** | Blade views, quick calls, collection helpers (`countriesCollection()`) |
| **DI (`WorldCountries`)** | Controllers, services, jobs, testable classes — full core API |

The core class is `final`, so collection methods live on `WorldCountriesBridge` and are exposed through the facade.

---

## 4. Validation flow

```mermaid
sequenceDiagram
    participant Request as HTTP Request
    participant Validator as Laravel Validator
    participant Rule as CountryCodeRule / RegionCodeRule
    participant WC as WorldCountries

    Request->>Validator: validate([...rules...])
    Validator->>Rule: validate(attribute, value, fail)
    Rule->>WC: hasCountry(value) or hasRegion(country, value)
    alt Valid
        WC-->>Rule: true
        Rule-->>Validator: pass
    else Invalid
        WC-->>Rule: false
        Rule-->>Validator: fail(message)
    end
```

### CountryCodeRule

```
Request value → WorldCountries::hasCountry($value) → pass or fail
```

Accepts alpha-2 (`PK`) or alpha-3 (`PAK`).

### RegionCodeRule

```
Constructor country code + request region value
    → WorldCountries::hasRegion($country, $region) → pass or fail
```

Requires a country code at construction time (typically `$request->country`).

---

## 5. Collection helpers & caching

```mermaid
flowchart TB
    Call["countriesCollection() / regionsCollection()"]
    Check{config cache enabled?}
    Direct["collect(worldCountries->countries())"]
    Cache["Cache::remember(key, ttl, callback)"]
    LaravelCache[Laravel cache store]
    Result[Illuminate\Support\Collection of DTOs]

    Call --> Check
    Check -->|false default| Direct
    Check -->|true| Cache
    Cache --> LaravelCache
    Direct --> Result
    Cache --> Result
```

| Setting | Default | Effect |
|---------|---------|--------|
| `cache` | `false` | Collections built fresh from in-memory core data each call |
| `cache_ttl` | `86400` | TTL when cache is enabled |

**Two levels of caching:**

1. **Per-request (always):** Core `WorldCountries` singleton loads JSON once and keeps indexes in memory.
2. **Cross-request (opt-in):** When `cache => true`, collection results are stored in Laravel's cache store.

Enable cross-request caching only when your cache driver is configured (file, Redis, etc.).

---

## 6. Artisan command flow

```mermaid
flowchart LR
    CLI[php artisan world-countries:*]
    Cmd[Command class]
    WC[WorldCountries]
    Output[Console output]

    CLI --> Cmd
    Cmd -->|resolve via DI| WC
    Cmd --> Output
```

| Command | Core methods used | Output |
|---------|-------------------|--------|
| `world-countries:info` | `countries()`, `regions()` per country | Counts + package version |
| `world-countries:country {code}` | `country()` or `countryByAlpha3()` | Name, alpha-2, alpha-3, numeric |
| `world-countries:regions {country}` | `regions()` | Table: code, name, type |

---

## 7. Data flow to JSON (core package)

This wrapper does not read files directly. All data access goes through the core:

```mermaid
flowchart LR
    WC[WorldCountries]
    CR[CountryRepository]
    RR[RegionRepository]
    JSON["data/*.json<br/>(in oc/world-countries)"]
    DTO["Country / Region DTOs"]

    WC --> CR
    WC --> RR
    CR --> JSON
    RR --> JSON
    CR --> DTO
    RR --> DTO
```

---

## 8. Request lifecycle example

A typical form submission validating country and region:

```mermaid
sequenceDiagram
    participant User as User
    participant Route as Route / Controller
    participant Validator as Validator
    participant CRule as CountryCodeRule
    participant RRule as RegionCodeRule
    participant WC as WorldCountries
    participant DB as Database

    User->>Route: POST /register {country: PK, region: PB}
    Route->>Validator: validate request
    Validator->>CRule: validate country
    CRule->>WC: hasCountry('PK')
    WC-->>CRule: true
    Validator->>RRule: validate region
    RRule->>WC: hasRegion('PK', 'PB')
    WC-->>RRule: true
    Validator-->>Route: passed
    Route->>DB: store user
    Route-->>User: success
```

---

## 9. Package development flow (Testbench)

When developing this package locally:

```bash
composer install
composer test                          # PHPUnit via Orchestra Testbench
vendor/bin/testbench tinker            # Interactive testing
vendor/bin/testbench world-countries:info
```

Testbench boots a minimal Laravel app with this package auto-loaded — no separate Laravel project required.

---

## 10. File map

| File | Role |
|------|------|
| `LaravelWorldCountriesServiceProvider.php` | Config merge, bindings, command registration |
| `Support/WorldCountriesBridge.php` | Facade target, `__call` delegation, collection + cache |
| `Facades/WorldCountries.php` | Static facade accessor |
| `Validation/CountryCodeRule.php` | Laravel validation for country codes |
| `Validation/RegionCodeRule.php` | Laravel validation for region codes |
| `Commands/*.php` | CLI wrappers around core API |
| `Support/helpers.php` | `collectCountries()`, `collectRegions()` |
| `config/world-countries.php` | Optional cache settings |

---

## Related

- [README.md](../README.md) — installation and usage
- [oc/world-countries](https://github.com/octacrafts/oc-world-countries) — core package source and API reference
