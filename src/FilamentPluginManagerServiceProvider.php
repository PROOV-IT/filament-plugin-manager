<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

final class FilamentPluginManagerServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('filament-plugin-manager')
            ->hasConfigFile('filament-plugin-manager')
            ->hasTranslations()
            ->hasViews()
            ->hasCommand(\Proovit\FilamentPluginManager\Console\Commands\MakePluginCommand::class);

        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }
}
