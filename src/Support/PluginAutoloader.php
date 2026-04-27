<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Support;

use Illuminate\Support\Facades\File;
use Proovit\FilamentPluginManager\Support\Archives\PluginArchiveInspection;

final class PluginAutoloader
{
    private static bool $registered = false;

    public function register(): void
    {
        if (self::$registered) {
            return;
        }

        spl_autoload_register(function (string $class): void {
            $plugins = \Illuminate\Support\Facades\DB::table('managed_plugins')
                ->where('status', 'enabled')
                ->get();

            foreach ($plugins as $plugin) {
                if (str_starts_with($class, $plugin->namespace)) {
                    $relativePath = str_replace([$plugin->namespace, '\\'], ['', DIRECTORY_SEPARATOR], $class);
                    $path = $plugin->current_path . DIRECTORY_SEPARATOR . 'src' . $relativePath . '.php';

                    if (file_exists($path)) {
                        require_once $path;
                    }
                }
            }
        }, true, true);

        self::$registered = true;
    }
}
