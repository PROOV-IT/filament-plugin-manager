<?php

declare(strict_types=1);

use Proovit\FilamentPluginManager\Support\PluginManifest;
use Proovit\FilamentPluginManager\Support\PluginManifestValidator;
use Tests\Fixtures\ExamplePluginDefinition;

it('validates a strict manifest', function (): void {
    $manifest = (new PluginManifestValidator)->validate([
        'name' => 'Example Plugin',
        'slug' => 'example-plugin',
        'version' => '1.2.3',
        'namespace' => 'Proovit\\Plugins\\Example\\',
        'entry' => ExamplePluginDefinition::class,
        'requires' => [
            'php' => '^8.3',
        ],
    ]);

    expect($manifest)->toBeInstanceOf(PluginManifest::class)
        ->and($manifest->slug())->toBe('example-plugin')
        ->and($manifest->entry())->toBe(ExamplePluginDefinition::class);
});

it('rejects invalid manifests', function (): void {
    (new PluginManifestValidator)->validate([
        'name' => 'Example Plugin',
        'slug' => 'invalid slug',
        'version' => '1.2.3',
        'namespace' => 'Proovit\\Plugins\\Example\\',
        'entry' => ExamplePluginDefinition::class,
        'requires' => [
            'php' => '^8.3',
        ],
    ]);
})->throws(InvalidArgumentException::class);
