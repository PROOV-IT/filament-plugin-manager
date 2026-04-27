<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Proovit\FilamentPluginManager\Exceptions\PluginInstallationException;
use Proovit\FilamentPluginManager\Support\Archives\PluginArchiveInspection;

final class PluginInstaller
{
    public function install(PluginArchiveInspection $inspection): void
    {
        $manifest = $inspection->manifest;
        $pluginDirectory = rtrim((string) config('filament-plugin-manager.plugins_path', base_path('plugins')), DIRECTORY_SEPARATOR);
        $targetPath = $pluginDirectory . DIRECTORY_SEPARATOR . $manifest->slug();

        if (File::exists($targetPath)) {
            throw new PluginInstallationException("Plugin [{$manifest->slug()}] is already installed.");
        }

        if (!File::ensureDirectoryExists($pluginDirectory)) {
            throw new PluginInstallationException("Unable to create plugins directory.");
        }

        if (!File::move($inspection->stagingPath, $targetPath)) {
            throw new PluginInstallationException("Failed to move plugin to installation directory.");
        }

        DB::transaction(function () use ($manifest, $targetPath) {
            DB::table('managed_plugins')->insert([
                'slug' => $manifest->slug(),
                'name' => $manifest->name(),
                'version' => $manifest->version(),
                'status' => 'installed',
                'namespace' => $manifest->namespace(),
                'entry_class' => $manifest->entry(),
                'current_path' => $targetPath,
                'manifest' => json_encode($manifest->toArray()),
                'installed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });
    }
}
