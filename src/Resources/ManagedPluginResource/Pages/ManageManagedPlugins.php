<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Resources\ManagedPluginResource\Pages;

use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Proovit\FilamentPluginManager\Resources\ManagedPluginResource;

final class ManageManagedPlugins extends ListRecords
{
    protected static string $resource = ManagedPluginResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('upload')
                ->label(__('filament-plugin-manager::filament-plugin-manager.actions.upload'))
                ->icon('heroicon-o-arrow-up-tray')
                ->url(ManagedPluginResource::getUrl('upload')),
        ];
    }
}
