<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Support;

use Filament\Panel;
use Proovit\FilamentPluginManager\Contracts\PluginContract;

abstract class ManagedPlugin implements PluginContract
{
    /**
     * Define the resources for this plugin.
     * @return array<class-string>
     */
    public function resources(): array
    {
        return [];
    }

    /**
     * Define the pages for this plugin.
     * @return array<class-string>
     */
    public function pages(): array
    {
        return [];
    }

    /**
     * Define the widgets for this plugin.
     * @return array<class-string>
     */
    public function widgets(): array
    {
        return [];
    }

    public function applyToPanel(Panel $panel): void
    {
        $panel->resources($this->resources());
        $panel->pages($this->pages());
        $panel->widgets($this->widgets());
    }
}
