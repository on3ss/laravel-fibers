# Fibers

A Laravel administration framework powered by Inertia.js and React.

Fibers aims to provide a Laravel-native developer experience for building extensible administration panels, with a React-based interface, customizable components and first-class theming.

**Status:** Early development. The package foundation is being established. APIs and features are subject to change.

## Requirements

- PHP 8.3+
- Laravel 13+
- Composer

## Installation

Install the package through Composer:

```bash
composer require on3ss/fibers
```

Publish the package configuration:

```bash
php artisan vendor:publish --tag=fibers-config
```

This creates `config/fibers.php` in your Laravel application.

## Configuration

The initial configuration file contains:

```php
return [
    'enabled' => env('FIBERS_ENABLED', true),

    'default_panel' => env('FIBERS_DEFAULT_PANEL', 'admin'),

    'panels' => [],

    'assets' => [
        'mode' => 'host',
    ],
];
```

### Configuration options

| Option | Description | Default |
|---|---|---|
| `enabled` | Enables or disables Fibers | `true` |
| `default_panel` | Default panel identifier | `admin` |
| `panels` | Panel configuration definitions | `[]` |
| `assets.mode` | Frontend asset integration strategy | `host` |

Environment variables:

```dotenv
FIBERS_ENABLED=true
FIBERS_DEFAULT_PANEL=admin
```

The `host` asset mode reserves frontend asset integration for the consuming application's Vite build. Frontend integration is not yet implemented.

## Development

Fibers is developed as a Composer package using Orchestra Testbench for its isolated Laravel development environment.

Clone the repository:

```bash
git clone https://github.com/on3ss/fibers.git
cd fibers
```

Install dependencies:

```bash
composer install
```

The package includes a Workbench application for local development.

Start the development server:

```bash
composer serve
```

The Workbench application is available at:

```text
http://localhost:8000
```

## Quality Checks

Run the package test suite:

```bash
composer test
```

Run unit tests:

```bash
composer test:unit
```

Run code formatting checks:

```bash
composer lint:check
```

Apply formatting:

```bash
composer lint
```

Run static analysis:

```bash
composer analyse
```

## Architecture

The intended architecture separates responsibilities:

- **PHP:** Resource definitions, validation, authorization and business operations.
- **Inertia.js:** Transport of normalized page data and schemas.
- **React:** Interface rendering and client-side interaction.
- **Tailwind CSS:** Styling and theme implementation.
- **Component registry:** Extensibility for application and third-party components.

These describe the intended architecture, not a claim that all these capabilities are currently available.

## Roadmap

Development is organized into milestones:

- **M1:** Package foundation, configuration, Workbench and quality tooling.
- **M2:** Panel architecture.
- **M3:** Inertia.js and React integration.
- **M4:** Theme system.
- **M5:** Extensible component and plugin architecture.
- **M6:** Form system.
- **M7:** Resources and tables.
- **M8:** Actions, authorization and relationships.
- **M9:** Dashboard and advanced functionality.
- **M10:** Ecosystem, documentation and release preparation.

## License

License information will be added before the first public release.
