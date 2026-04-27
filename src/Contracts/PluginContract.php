<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Contracts;

use Filament\Panel;
use Proovit\FilamentPluginManager\Support\HookManager;

interface PluginContract
{
    public function boot(HookManager $hooks): void;

    public function applyToPanel(Panel $panel): void;
}
