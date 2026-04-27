<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Enums;

enum PluginUpdateStatus: string
{
    case Pending = 'pending';
    case Running = 'running';
    case Successful = 'successful';
    case Failed = 'failed';
    case RolledBack = 'rolled_back';
}
