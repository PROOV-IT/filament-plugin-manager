<?php

declare(strict_types=1);

use Proovit\FilamentPluginManager\Support\PluginUploadService;
use Tests\Support\PluginArchiveFactory;

it('stages a valid plugin archive without autoloading the entry class', function (): void {
    $archive = PluginArchiveFactory::make([
        'name' => 'Example Plugin',
        'slug' => 'example-plugin',
        'version' => '1.2.3',
        'namespace' => 'Proovit\\Plugins\\Example\\',
        'entry' => 'Proovit\\Plugins\\Example\\ExamplePlugin',
        'requires' => [
            'php' => '^8.3',
        ],
        'signature' => 'signed-fixture',
    ]);

    $result = null;

    try {
        $result = app(PluginUploadService::class)->upload($archive);

        expect($result->manifest()->slug())->toBe('example-plugin')
            ->and($result->manifest()->version())->toBe('1.2.3')
            ->and(file_exists($result->stagingPath().'/plugin.json'))->toBeTrue();
    } finally {
        PluginArchiveFactory::cleanup($archive, $result?->stagingPath());
    }
});

it('rejects archives with path traversal entries', function (): void {
    $archive = PluginArchiveFactory::make([
        'name' => 'Example Plugin',
        'slug' => 'example-plugin',
        'version' => '1.2.3',
        'namespace' => 'Proovit\\Plugins\\Example\\',
        'entry' => 'Proovit\\Plugins\\Example\\ExamplePlugin',
        'requires' => [
            'php' => '^8.3',
        ],
        'signature' => 'signed-fixture',
    ], [
        '../evil.php' => '<?php echo 1;',
    ]);

    try {
        app(PluginUploadService::class)->upload($archive);
    } finally {
        PluginArchiveFactory::cleanup($archive);
    }
})->throws(InvalidArgumentException::class, 'path traversal');

it('rejects archives without plugin.json at the root', function (): void {
    $archive = PluginArchiveFactory::make([
        'name' => 'Example Plugin',
        'slug' => 'example-plugin',
        'version' => '1.2.3',
        'namespace' => 'Proovit\\Plugins\\Example\\',
        'entry' => 'Proovit\\Plugins\\Example\\ExamplePlugin',
        'requires' => [
            'php' => '^8.3',
        ],
        'signature' => 'signed-fixture',
    ], [
        'src/Example.php' => '<?php echo 1;',
    ], false);

    try {
        app(PluginUploadService::class)->upload($archive);
    } finally {
        PluginArchiveFactory::cleanup($archive);
    }
})->throws(InvalidArgumentException::class, 'plugin.json');

it('rejects forbidden files in the archive', function (): void {
    $archive = PluginArchiveFactory::make([
        'name' => 'Example Plugin',
        'slug' => 'example-plugin',
        'version' => '1.2.3',
        'namespace' => 'Proovit\\Plugins\\Example\\',
        'entry' => 'Proovit\\Plugins\\Example\\ExamplePlugin',
        'requires' => [
            'php' => '^8.3',
        ],
        'signature' => 'signed-fixture',
    ], [
        '.env' => 'APP_KEY=base64:test',
    ]);

    try {
        app(PluginUploadService::class)->upload($archive);
    } finally {
        PluginArchiveFactory::cleanup($archive);
    }
})->throws(InvalidArgumentException::class, 'forbidden file');

it('rejects unsigned archives when signatures are required', function (): void {
    $archive = PluginArchiveFactory::make([
        'name' => 'Example Plugin',
        'slug' => 'example-plugin',
        'version' => '1.2.3',
        'namespace' => 'Proovit\\Plugins\\Example\\',
        'entry' => 'Proovit\\Plugins\\Example\\ExamplePlugin',
        'requires' => [
            'php' => '^8.3',
        ],
    ]);

    try {
        app(PluginUploadService::class)->upload($archive);
    } finally {
        PluginArchiveFactory::cleanup($archive);
    }
})->throws(InvalidArgumentException::class, 'signature');
