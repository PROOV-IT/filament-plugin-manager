<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Support\Archives;

use Proovit\FilamentPluginManager\Support\PluginManifest;

final class PluginUploadResult
{
    public function __construct(
        public readonly PluginArchiveInspection $inspection,
    ) {}

    public function manifest(): PluginManifest
    {
        return $this->inspection->manifest;
    }

    public function archivePath(): string
    {
        return $this->inspection->archivePath;
    }

    public function stagingPath(): string
    {
        return $this->inspection->stagingPath;
    }

    public function manifestPath(): string
    {
        return $this->inspection->manifestPath;
    }
}
