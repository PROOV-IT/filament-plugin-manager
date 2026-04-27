<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Support\Archives;

use Proovit\FilamentPluginManager\Support\PluginManifest;

final class PluginArchiveInspection
{
    public function __construct(
        public readonly string $archivePath,
        public readonly string $stagingPath,
        public readonly string $manifestPath,
        public readonly PluginManifest $manifest,
        public readonly string $checksum,
    ) {}
}
