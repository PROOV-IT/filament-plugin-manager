<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Resources;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Proovit\FilamentPluginManager\Enums\PluginUpdateStatus;
use Proovit\FilamentPluginManager\Models\PluginUpdateLog;
use Proovit\FilamentPluginManager\Resources\PluginUpdateLogResource\Pages\ManagePluginUpdateLogs;

final class PluginUpdateLogResource extends Resource
{
    protected static ?string $model = PluginUpdateLog::class;

    protected static ?string $slug = 'plugin-manager/update-logs';

    public static function getModelLabel(): string
    {
        return __('filament-plugin-manager::filament-plugin-manager.resources.update_log.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament-plugin-manager::filament-plugin-manager.resources.update_log.plural');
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
                TextColumn::make('plugin_slug')->label(__('filament-plugin-manager::filament-plugin-manager.columns.slug'))->searchable()->sortable(),
                TextColumn::make('from_version')->label(__('filament-plugin-manager::filament-plugin-manager.columns.from_version'))->toggleable(),
                TextColumn::make('to_version')->label(__('filament-plugin-manager::filament-plugin-manager.columns.to_version'))->sortable(),
                TextColumn::make('status')
                    ->label(__('filament-plugin-manager::filament-plugin-manager.columns.status'))
                    ->badge()
                    ->formatStateUsing(static fn (PluginUpdateStatus|string $state): string => __('filament-plugin-manager::filament-plugin-manager.statuses.'.($state instanceof PluginUpdateStatus ? $state->value : $state))),
                TextColumn::make('created_at')->label(__('filament-plugin-manager::filament-plugin-manager.columns.created_at'))->dateTime()->sortable(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManagePluginUpdateLogs::route('/'),
        ];
    }
}
