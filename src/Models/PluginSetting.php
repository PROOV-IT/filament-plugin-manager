<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Models;

use Illuminate\Database\Eloquent\Model;

final class PluginSetting extends Model
{
    protected $table = 'plugin_settings';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'plugin_slug',
        'key',
        'value',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'value' => 'array',
    ];
}
