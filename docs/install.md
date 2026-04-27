# Install

## Requirements

- PHP 8.3 or newer
- Laravel 13
- Filament 5

## Install the package

```bash
composer require proovit/filament-plugin-manager
```

## Register the plugin

```php
->plugins([
    \Proovit\FilamentPluginManager\PluginManagerPlugin::make(),
])
```

## Publish configuration

```bash
php artisan vendor:publish --tag=filament-plugin-manager-config
```
