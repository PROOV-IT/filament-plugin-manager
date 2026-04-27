<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Resources\PluginUpdateLogResource\Pages;

use Filament\Resources\Pages\ListRecords;
use Proovit\FilamentPluginManager\Resources\PluginUpdateLogResource;

final class ManagePluginUpdateLogs extends ListRecords
{
    protected static string $resource = PluginUpdateLogResource::class;
}
