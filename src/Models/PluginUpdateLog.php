<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Models;

use Illuminate\Database\Eloquent\Model;
use Proovit\FilamentPluginManager\Enums\PluginUpdateStatus;

final class PluginUpdateLog extends Model
{
    protected $table = 'plugin_update_logs';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'plugin_slug',
        'from_version',
        'to_version',
        'status',
        'error',
        'steps',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'steps' => 'array',
        'status' => PluginUpdateStatus::class,
    ];
}
