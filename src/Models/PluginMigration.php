<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Models;

use Illuminate\Database\Eloquent\Model;

final class PluginMigration extends Model
{
    protected $table = 'plugin_migrations';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'plugin_slug',
        'migration',
        'batch',
        'executed_at',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'executed_at' => 'datetime',
        'batch' => 'integer',
    ];
}
