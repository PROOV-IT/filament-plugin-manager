<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Proovit\FilamentPluginManager\Support\PluginKernel;
use Proovit\FilamentPluginManager\Support\PluginRegistry;

final class PluginManagerPlugin implements Plugin
{
    public function getId(): string
    {
        return 'filament-plugin-manager';
    }

    public function register(Panel $panel): void
    {
        // Boot the kernel to load enabled plugins
        app(PluginKernel::class)->boot();

        // Register plugin resources/pages/widgets into the panel
        $registry = app(PluginRegistry::class);
        
        foreach ($registry->all() as $slug => $plugin) {
            if (method_exists($plugin, 'applyToPanel')) {
                $plugin->applyToPanel($panel);
            }
        }
    }

    public function boot(Panel $panel): void
    {
        // Boot logic
    }

    public static function make(): static
    {
        return app(static::class);
    }
}
