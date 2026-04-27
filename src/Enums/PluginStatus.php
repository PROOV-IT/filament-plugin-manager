<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Enums;

enum PluginStatus: string
{
    case Uploaded = 'uploaded';
    case Validated = 'validated';
    case Installed = 'installed';
    case Enabled = 'enabled';
    case Disabled = 'disabled';
    case Upgrading = 'upgrading';
    case Failed = 'failed';
    case RollbackRequired = 'rollback_required';
    case Removed = 'removed';
}
