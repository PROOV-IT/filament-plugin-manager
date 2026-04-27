<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Support;

final class PluginRegistry
{
    /** @var array<string, \Proovit\FilamentPluginManager\Contracts\PluginContract> */
    private array $plugins = [];

    public function register(string $slug, \Proovit\FilamentPluginManager\Contracts\PluginContract $plugin): void
    {
        $this->plugins[$slug] = $plugin;
    }

    public function get(string $slug): ?\Proovit\FilamentPluginManager\Contracts\PluginContract
    {
        return $this->plugins[$slug] ?? null;
    }

    /** @return array<string, \Proovit\FilamentPluginManager\Contracts\PluginContract> */
    public function all(): array
    {
        return $this->plugins;
    }
}
