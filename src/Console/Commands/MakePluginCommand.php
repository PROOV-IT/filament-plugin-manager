<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

final class MakePluginCommand extends Command
{
    protected $signature = 'plugin:make {name}';

    protected $description = 'Create a new plugin scaffold';

    public function handle(): int
    {
        $name = (string) $this->argument('name');
        $slug = Str::kebab($name);
        $studlyName = Str::studly($name);
        $namespace = "ProovIt\\Plugins\\{$studlyName}";
        
        $basePath = base_path("plugins-dev/{$slug}");

        if (File::exists($basePath)) {
            $this->error("Plugin [{$slug}] already exists.");
            return self::FAILURE;
        }

        File::makeDirectory("{$basePath}/src/Providers", 0755, true);
        File::makeDirectory("{$basePath}/database/migrations", 0755, true);
        File::makeDirectory("{$basePath}/resources/views", 0755, true);
        File::makeDirectory("{$basePath}/tests", 0755, true);

        $pluginClass = <<<PHP
<?php

declare(strict_types=1);

namespace {$namespace};

use Proovit\FilamentPluginManager\Support\ManagedPlugin;
use Proovit\FilamentPluginManager\Support\HookManager;

final class {$studlyName}Plugin extends ManagedPlugin
{
    public function boot(HookManager \$hooks): void
    {
        // Register hooks here
    }
}
PHP;

        File::put("{$basePath}/src/{$studlyName}Plugin.php", $pluginClass);

        $manifest = json_encode([
            'name' => $name,
            'slug' => $slug,
            'version' => '1.0.0',
            'namespace' => $namespace . '\\',
            'entry' => $namespace . '\\' . $studlyName . 'Plugin',
            'requires' => ['php' => '^8.3', 'filament' => '^5.0'],
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

        File::put("{$basePath}/plugin.json", $manifest);

        $this->info("Plugin [{$name}] created at plugins-dev/{$slug}");

        return self::SUCCESS;
    }
}
