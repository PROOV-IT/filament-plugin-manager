# proovit/filament-plugin-manager

Filament 5 plugin scaffold for managing uploaded plugins with strict manifests, controlled installation, and rollback-oriented metadata.

## What it does

- provides a Filament plugin entry point for admin panels
- stores plugin metadata in dedicated tables
- validates strict plugin manifests before a plugin is accepted
- keeps update logs and plugin settings in separate tables
- exposes a Filament resource for managed plugins and a resource for update logs

## Requirements

- PHP 8.3+
- Laravel 13+
- Filament 5+
- `spatie/laravel-package-tools`

## Install

```bash
composer require proovit/filament-plugin-manager
```

Register the plugin in your panel:

```php
->plugins([
    \Proovit\FilamentPluginManager\PluginManagerPlugin::make(),
])
```

## Documentation

- [Install](docs/install.md)
- [Configuration](docs/configuration.md)
- [Roadmap](docs/roadmap.md)
- [Admin guide](docs/admin-guide.md)
- [Plugin authoring](docs/plugin-authoring.md)
- [Security](docs/security.md)
- [Release notes](docs/release-notes.md)

The admin area already includes a plugin upload page with archive validation, a strict manifest reader, and a temporary extraction sandbox.

## Release notes

### 0.1.0

- Initial plugin manager scaffold
- Strict manifest validation, plugin registry support, Filament resources, and database tables
