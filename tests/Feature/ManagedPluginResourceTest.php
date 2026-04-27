<?php

declare(strict_types=1);

use Proovit\FilamentPluginManager\Resources\ManagedPluginResource;

it('registers the upload page on the managed plugin resource', function (): void {
    expect(ManagedPluginResource::getPages())
        ->toHaveKey('upload');
});
