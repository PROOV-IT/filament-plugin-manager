<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Resources\ManagedPluginResource\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Components\Actions as SchemaActions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Http\UploadedFile;
use Proovit\FilamentPluginManager\Exceptions\PluginArchiveValidationException;
use Proovit\FilamentPluginManager\Resources\ManagedPluginResource;
use Proovit\FilamentPluginManager\Support\PluginUploadService;
use Throwable;

/**
 * @property Schema $form
 */
final class UploadManagedPlugin extends Page
{
    /**
     * @var array<string, mixed>
     */
    public array $data = [
        'archive' => null,
    ];

    /**
     * @var array<string, mixed>|null
     */
    public ?array $lastUpload = null;

    protected static ?string $slug = 'plugin-manager/plugins/upload';

    public function getView(): string
    {
        return 'filament-plugin-manager::pages.upload-managed-plugin';
    }

    public function getTitle(): string
    {
        return __('filament-plugin-manager::filament-plugin-manager.upload.title');
    }

    public static function getNavigationLabel(): string
    {
        return __('filament-plugin-manager::filament-plugin-manager.upload.navigation');
    }

    public static function shouldRegisterNavigation(array $parameters = []): bool
    {
        return false;
    }

    public static function getNavigationGroup(): string
    {
        return ManagedPluginResource::getNavigationGroup();
    }

    public function mount(): void
    {
        $this->form->fill($this->data);
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('filament-plugin-manager::filament-plugin-manager.upload.section.heading'))
                ->description(__('filament-plugin-manager::filament-plugin-manager.upload.section.body'))
                ->schema([
                    FileUpload::make('archive')
                        ->label(__('filament-plugin-manager::filament-plugin-manager.upload.fields.archive'))
                        ->required()
                        ->storeFiles(false)
                        ->acceptedFileTypes((array) config('filament-plugin-manager.uploads.allowed_mime_types', []))
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('filament-plugin-manager::filament-plugin-manager.upload.note.heading'))
                ->description(__('filament-plugin-manager::filament-plugin-manager.upload.note.body')),
            $this->getFormContentComponent(),
        ]);
    }

    /**
     * @return array<Action>
     */
    protected function getFormActions(): array
    {
        return [
            Action::make('upload')
                ->label(__('filament-plugin-manager::filament-plugin-manager.upload.actions.upload'))
                ->icon('heroicon-o-arrow-up-tray')
                ->submit('upload'),
        ];
    }

    public function upload(): void
    {
        $archive = $this->data['archive'] ?? null;

        if (! $archive instanceof UploadedFile) {
            Notification::make()
                ->title(__('filament-plugin-manager::filament-plugin-manager.upload.notifications.failed_title'))
                ->body(__('filament-plugin-manager::filament-plugin-manager.upload.notifications.invalid_archive'))
                ->danger()
                ->send();

            return;
        }

        try {
            $result = app(PluginUploadService::class)->upload($archive);

            $this->lastUpload = [
                'name' => $result->manifest()->name(),
                'slug' => $result->manifest()->slug(),
                'version' => $result->manifest()->version(),
                'staging_path' => $result->stagingPath(),
                'archive_path' => $result->archivePath(),
            ];
            $this->data['archive'] = null;
            $this->form->fill($this->data);

            Notification::make()
                ->title(__('filament-plugin-manager::filament-plugin-manager.upload.notifications.success_title'))
                ->body(__('filament-plugin-manager::filament-plugin-manager.upload.notifications.success_body', [
                    'slug' => $result->manifest()->slug(),
                    'version' => $result->manifest()->version(),
                ]))
                ->success()
                ->send();
        } catch (PluginArchiveValidationException $exception) {
            Notification::make()
                ->title(__('filament-plugin-manager::filament-plugin-manager.upload.notifications.failed_title'))
                ->body($exception->getMessage())
                ->danger()
                ->send();
        } catch (Throwable $exception) {
            Notification::make()
                ->title(__('filament-plugin-manager::filament-plugin-manager.upload.notifications.failed_title'))
                ->body($exception->getMessage())
                ->danger()
                ->send();
        }
    }

    protected function getFormContentComponent(): Component
    {
        return Form::make([EmbeddedSchema::make('form')])
            ->id('form')
            ->livewireSubmitHandler('upload')
            ->footer([
                SchemaActions::make($this->getFormActions())
                    ->fullWidth(true)
                    ->sticky(true)
                    ->key('form-actions'),
            ]);
    }
}
