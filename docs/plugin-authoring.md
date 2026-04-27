# Plugin Authoring

Plugin archives should expose a `plugin.json` manifest at the archive root.

## Minimum manifest fields

- `name`
- `slug`
- `version`
- `namespace`
- `entry`
- `requires`

## Installation example

```php
->plugins([
    \Proovit\FilamentPluginManager\PluginManagerPlugin::make(),
])
```
