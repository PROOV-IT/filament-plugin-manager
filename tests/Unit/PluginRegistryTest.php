<?php

declare(strict_types=1);

use Proovit\FilamentPluginManager\Support\PluginManifest;
use Proovit\FilamentPluginManager\Support\PluginRegistry;
use Tests\Fixtures\ExamplePluginDefinition;

it('stores manifests by slug', function (): void {
    $registry = new PluginRegistry;
    $manifest = PluginManifest::fromArray([
        'name' => 'Example Plugin',
        'slug' => 'example-plugin',
        'version' => '1.2.3',
        'namespace' => 'Proovit\\Plugins\\Example\\',
        'entry' => ExamplePluginDefinition::class,
        'requires' => [
            'php' => '^8.3',
        ],
    ]);

    $registry->register($manifest);

    expect($registry->has('example-plugin'))->toBeTrue()
        ->and($registry->get('example-plugin'))->toBe($manifest);
});
