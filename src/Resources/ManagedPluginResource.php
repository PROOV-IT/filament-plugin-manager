<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Resources;

use Filament\Actions\Action;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Proovit\FilamentPluginManager\Enums\PluginStatus;
use Proovit\FilamentPluginManager\Models\ManagedPlugin;
use Proovit\FilamentPluginManager\Resources\ManagedPluginResource\Pages\ManageManagedPlugins;
use Proovit\FilamentPluginManager\Resources\ManagedPluginResource\Pages\UploadManagedPlugin;

final class ManagedPluginResource extends Resource
{
    protected static ?string $model = ManagedPlugin::class;

    protected static ?string $slug = 'plugin-manager/plugins';

    public static function getModelLabel(): string
    {
        return __('filament-plugin-manager::filament-plugin-manager.resources.plugin.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament-plugin-manager::filament-plugin-manager.resources.plugin.plural');
    }

    public static function getNavigationGroup(): string
    {
        return __('filament-plugin-manager::filament-plugin-manager.navigation.group');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label(__('filament-plugin-manager::filament-plugin-manager.columns.name'))->searchable()->sortable(),
                TextColumn::make('slug')->label(__('filament-plugin-manager::filament-plugin-manager.columns.slug'))->searchable()->toggleable(),
                TextColumn::make('version')->label(__('filament-plugin-manager::filament-plugin-manager.columns.version'))->badge(),
                TextColumn::make('status')
                    ->label(__('filament-plugin-manager::filament-plugin-manager.columns.status'))
                    ->badge()
                    ->formatStateUsing(static fn (PluginStatus|string $state): string => __('filament-plugin-manager::filament-plugin-manager.statuses.'.($state instanceof PluginStatus ? $state->value : $state))),
                TextColumn::make('namespace')->label(__('filament-plugin-manager::filament-plugin-manager.columns.namespace'))->toggleable(),
                TextColumn::make('entry_class')->label(__('filament-plugin-manager::filament-plugin-manager.columns.entry_class'))->toggleable(),
                TextColumn::make('updated_at')->label(__('filament-plugin-manager::filament-plugin-manager.columns.updated_at'))->dateTime()->sortable()->toggleable(),
            ])
            ->actions([
                Action::make('enable')
                    ->label(__('filament-plugin-manager::filament-plugin-manager.actions.enable'))
                    ->visible(fn (ManagedPlugin $record): bool => $record->status->value !== 'enabled')
                    ->action(function (ManagedPlugin $record): void {
                        $record->markEnabled();
                    }),
                Action::make('disable')
                    ->label(__('filament-plugin-manager::filament-plugin-manager.actions.disable'))
                    ->visible(fn (ManagedPlugin $record): bool => $record->status->value === 'enabled')
                    ->action(function (ManagedPlugin $record): void {
                        $record->markDisabled();
                    }),
            ])
            ->defaultSort('updated_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageManagedPlugins::route('/'),
            'upload' => UploadManagedPlugin::route('/upload'),
        ];
    }
}
