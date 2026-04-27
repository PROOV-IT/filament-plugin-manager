<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Proovit\FilamentPluginManager\Enums\PluginStatus;

/**
 * @property string $slug
 * @property string $name
 * @property string $version
 * @property PluginStatus $status
 * @property string $namespace
 * @property string $entry_class
 * @property string $current_path
 * @property string|null $previous_path
 * @property array<string, mixed> $manifest
 * @property Carbon|null $enabled_at
 * @property Carbon|null $installed_at
 */
final class ManagedPlugin extends Model
{
    protected $table = 'managed_plugins';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'name',
        'version',
        'status',
        'namespace',
        'entry_class',
        'current_path',
        'previous_path',
        'manifest',
        'enabled_at',
        'installed_at',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'manifest' => 'array',
        'enabled_at' => 'datetime',
        'installed_at' => 'datetime',
        'status' => PluginStatus::class,
    ];

    public function markEnabled(): void
    {
        $this->forceFill([
            'status' => PluginStatus::Enabled,
            'enabled_at' => now(),
        ])->save();
    }

    public function markDisabled(): void
    {
        $this->forceFill([
            'status' => PluginStatus::Disabled,
        ])->save();
    }

    public function markValidated(): void
    {
        $this->forceFill([
            'status' => PluginStatus::Validated,
        ])->save();
    }

    public function markInstalled(): void
    {
        $this->forceFill([
            'status' => PluginStatus::Installed,
            'installed_at' => now(),
        ])->save();
    }

    public function markUpgrading(): void
    {
        $this->forceFill([
            'status' => PluginStatus::Upgrading,
        ])->save();
    }

    public function markFailed(): void
    {
        $this->forceFill([
            'status' => PluginStatus::Failed,
        ])->save();
    }
}
