<?php

declare(strict_types=1);

use Proovit\FilamentPluginManager\PluginManagerPlugin;

it('registers the plugin entry point', function (): void {
    expect(PluginManagerPlugin::make()->getId())->toBe('plugin-manager');
});
