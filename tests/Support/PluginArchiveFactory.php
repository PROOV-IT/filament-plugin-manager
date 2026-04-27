<?php

declare(strict_types=1);

namespace Tests\Support;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use JsonException;
use ZipArchive;

final class PluginArchiveFactory
{
    /**
     * @param  array<string, mixed>  $manifest
     * @param  array<string, string>  $entries
     */
    public static function make(array $manifest, array $entries = [], bool $includeManifest = true): UploadedFile
    {
        $directory = sys_get_temp_dir().DIRECTORY_SEPARATOR.'filament-plugin-manager-tests'.DIRECTORY_SEPARATOR.Str::uuid()->toString();
        $filesystem = new Filesystem;
        $filesystem->ensureDirectoryExists($directory);

        $path = $directory.DIRECTORY_SEPARATOR.'plugin.zip';
        $zip = new ZipArchive;

        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Unable to create plugin archive fixture.');
        }

        try {
            if ($includeManifest) {
                try {
                    $zip->addFromString('plugin.json', json_encode($manifest, JSON_THROW_ON_ERROR));
                } catch (JsonException $exception) {
                    throw new \RuntimeException('Unable to encode plugin manifest fixture.', previous: $exception);
                }
            }

            foreach ($entries as $name => $contents) {
                $zip->addFromString($name, $contents);
            }
        } finally {
            $zip->close();
        }

        return new UploadedFile($path, 'plugin.zip', 'application/zip', null, true);
    }

    public static function cleanup(UploadedFile $archive, ?string $stagingPath = null): void
    {
        $filesystem = new Filesystem;

        if ($stagingPath !== null && $filesystem->exists($stagingPath)) {
            $filesystem->deleteDirectory($stagingPath);
        }

        $filesystem->deleteDirectory(dirname($archive->getPathname()));
    }
}
