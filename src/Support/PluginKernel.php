<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Support;

final class PluginKernel
{
    public function __construct(
        private readonly PluginAutoloader $autoloader,
        private readonly PluginRegistry $registry,
        private readonly HookManager $hooks,
    ) {}

    public function boot(): void
    {
        $this->autoloader->register();

        $plugins = \Illuminate\Support\Facades\DB::table('managed_plugins')
            ->where('status', 'enabled')
            ->get();

        foreach ($plugins as $plugin) {
            if (class_exists($plugin->entry_class)) {
                $instance = new $plugin->entry_class();
                $instance->boot($this->hooks);
                $this->registry->register($plugin->slug, $instance);
            }
        }
    }
}
