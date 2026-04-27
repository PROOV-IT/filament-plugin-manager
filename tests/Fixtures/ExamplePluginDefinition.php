<?php

declare(strict_types=1);

namespace Tests\Fixtures;

use Proovit\FilamentPluginManager\Contracts\PluginContract;

final class ExamplePluginDefinition implements PluginContract
{
    public function filamentResources(): array
    {
        return [];
    }

    public function filamentPages(): array
    {
        return [];
    }

    public function filamentWidgets(): array
    {
        return [];
    }

    public function capabilities(): array
    {
        return [];
    }
}
