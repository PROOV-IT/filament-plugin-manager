<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Support\Archives;

use Illuminate\Filesystem\Filesystem;
use Proovit\FilamentPluginManager\Exceptions\PluginArchiveExtractionException;
use ZipArchive;

final class PluginArchiveExtractor
{
    public function __construct(
        private readonly Filesystem $files,
    ) {}

    public function extract(PluginArchiveInspection $inspection): string
    {
        $this->files->ensureDirectoryExists($inspection->stagingPath);

        $zip = new ZipArchive;

        if ($zip->open($inspection->archivePath) !== true) {
            throw new PluginArchiveExtractionException('Unable to open uploaded archive for extraction.');
        }

        try {
            if (! $zip->extractTo($inspection->stagingPath)) {
                throw new PluginArchiveExtractionException('Unable to extract uploaded archive.');
            }
        } finally {
            $zip->close();
        }

        $this->guardExtractionSandbox($inspection->stagingPath);

        if (! $this->files->exists($inspection->stagingPath.'/plugin.json')) {
            $this->files->deleteDirectory($inspection->stagingPath);

            throw new PluginArchiveExtractionException('Extracted archive is missing plugin.json.');
        }

        return $inspection->stagingPath;
    }

    private function guardExtractionSandbox(string $stagingPath): void
    {
        $basePath = realpath($stagingPath);

        if ($basePath === false) {
            throw new PluginArchiveExtractionException('Unable to resolve the extraction sandbox.');
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($basePath, \FilesystemIterator::SKIP_DOTS),
        );

        foreach ($iterator as $item) {
            $itemPath = (string) $item;

            if (is_link($itemPath)) {
                $this->files->deleteDirectory($stagingPath);

                throw new PluginArchiveExtractionException('Extracted archive contains a symlink.');
            }

            $resolved = realpath($itemPath);

            if ($resolved === false || ! str_starts_with($resolved, $basePath)) {
                $this->files->deleteDirectory($stagingPath);

                throw new PluginArchiveExtractionException('Extracted archive escaped the staging directory.');
            }
        }
    }
}
