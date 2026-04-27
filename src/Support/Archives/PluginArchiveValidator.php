<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Support\Archives;

use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use JsonException;
use Proovit\FilamentPluginManager\Exceptions\PluginArchiveValidationException;
use Proovit\FilamentPluginManager\Support\PluginManifestValidator;
use ZipArchive;

final class PluginArchiveValidator
{
    public function __construct(
        private readonly PluginManifestValidator $manifestValidator,
    ) {}

    public function inspect(UploadedFile $archive): PluginArchiveInspection
    {
        $archivePath = $archive->getRealPath() ?: $archive->getPathname();

        if (! is_file($archivePath)) {
            throw new PluginArchiveValidationException('Uploaded archive is not readable.');
        }

        $this->validateUploadMetadata($archive);

        $zip = new ZipArchive;

        if ($zip->open($archivePath) !== true) {
            throw new PluginArchiveValidationException('Uploaded archive is not a valid ZIP file.');
        }

        try {
            $manifestPath = null;
            for ($index = 0; $index < $zip->numFiles; $index++) {
                $entryName = $this->normalizeEntryName((string) $zip->getNameIndex($index));

                if ($entryName === 'plugin.json') {
                    $manifestPath = $entryName;
                }

                $this->validateEntryName($entryName);
            }

            if ($manifestPath === null) {
                throw new PluginArchiveValidationException('Uploaded archive must contain plugin.json at the root.');
            }

            $manifestContents = $zip->getFromName('plugin.json');

            if ($manifestContents === false) {
                throw new PluginArchiveValidationException('Uploaded archive could not read plugin.json.');
            }

            try {
                $manifestData = json_decode($manifestContents, true, 512, JSON_THROW_ON_ERROR);
            } catch (JsonException $exception) {
                throw new PluginArchiveValidationException('plugin.json must contain valid JSON.', previous: $exception);
            }

            if (! is_array($manifestData)) {
                throw new PluginArchiveValidationException('plugin.json must decode to an object.');
            }

            $manifest = $this->manifestValidator->validate($manifestData, false);
            $checksum = hash_file('sha256', $archivePath);

            if ($checksum === false) {
                throw new PluginArchiveValidationException('Unable to compute archive checksum.');
            }

            $this->validateChecksum($manifestData, $checksum);
            $this->validateSignature($manifestData);

            $stagingPath = rtrim((string) $this->option('filament-plugin-manager.temporary_path', sys_get_temp_dir().DIRECTORY_SEPARATOR.'filament-plugin-manager'), DIRECTORY_SEPARATOR);
            $stagingPath .= DIRECTORY_SEPARATOR.'uploads'.DIRECTORY_SEPARATOR.Str::uuid()->toString();

            return new PluginArchiveInspection(
                archivePath: $archivePath,
                stagingPath: $stagingPath,
                manifestPath: 'plugin.json',
                manifest: $manifest,
                checksum: $checksum,
            );
        } finally {
            $zip->close();
        }
    }

    private function validateUploadMetadata(UploadedFile $archive): void
    {
        $maxSizeKb = (int) $this->option('filament-plugin-manager.max_upload_size_kb', 51200);
        $sizeKb = (int) ceil($archive->getSize() / 1024);

        if ($sizeKb > $maxSizeKb) {
            throw new PluginArchiveValidationException('Uploaded archive exceeds the configured maximum size.');
        }

        $extension = strtolower((string) $archive->getClientOriginalExtension());

        if ($extension !== 'zip') {
            throw new PluginArchiveValidationException('Uploaded archive must use the ZIP extension.');
        }

        $allowedMimeTypes = (array) $this->option('filament-plugin-manager.uploads.allowed_mime_types', [
            'application/zip',
            'application/x-zip-compressed',
            'application/octet-stream',
        ]);
        $mimeType = (string) ($archive->getMimeType() ?? '');

        if ($allowedMimeTypes !== [] && ! in_array($mimeType, $allowedMimeTypes, true)) {
            throw new PluginArchiveValidationException('Uploaded archive MIME type is not allowed.');
        }
    }

    private function validateEntryName(string $entryName): void
    {
        if ($entryName === '') {
            throw new PluginArchiveValidationException('Uploaded archive contains an empty entry name.');
        }

        if (str_starts_with($entryName, '/') || preg_match('/^[A-Za-z]:[\\\\\\/]/', $entryName) === 1) {
            throw new PluginArchiveValidationException('Uploaded archive contains an absolute path.');
        }

        foreach (explode('/', $entryName) as $segment) {
            if ($segment === '..') {
                throw new PluginArchiveValidationException('Uploaded archive contains a path traversal segment.');
            }
        }

        $forbiddenFiles = (array) $this->option('filament-plugin-manager.uploads.forbidden_files', [
            '.env',
            '.env.example',
            'composer.lock',
        ]);
        $forbiddenExtensions = array_map('strtolower', (array) $this->option('filament-plugin-manager.uploads.forbidden_extensions', [
            'phar',
            'exe',
            'sh',
            'bat',
            'cmd',
        ]));
        $basename = basename($entryName);
        $extension = strtolower(pathinfo($entryName, PATHINFO_EXTENSION));

        if (in_array($basename, $forbiddenFiles, true)) {
            throw new PluginArchiveValidationException("Uploaded archive contains forbidden file [{$basename}].");
        }

        if ($extension !== '' && in_array($extension, $forbiddenExtensions, true)) {
            throw new PluginArchiveValidationException("Uploaded archive contains forbidden extension [{$extension}].");
        }
    }

    /**
     * @param  array<string, mixed>  $manifestData
     */
    private function validateChecksum(array $manifestData, string $checksum): void
    {
        $expected = $manifestData['checksum'] ?? null;

        if (! is_string($expected) || $expected === '') {
            return;
        }

        $parts = explode(':', $expected, 2);
        $expected = trim($parts[1] ?? $parts[0]);

        if (! hash_equals($expected, $checksum)) {
            throw new PluginArchiveValidationException('Uploaded archive checksum does not match plugin.json.');
        }
    }

    /**
     * @param  array<string, mixed>  $manifestData
     */
    private function validateSignature(array $manifestData): void
    {
        if (! (bool) $this->option('filament-plugin-manager.uploads.require_signature', true)) {
            return;
        }

        $signature = $manifestData['signature'] ?? null;

        if (! is_string($signature) || $signature === '') {
            throw new PluginArchiveValidationException('Uploaded archive must include a plugin signature.');
        }
    }

    private function option(string $key, mixed $default): mixed
    {
        try {
            return config($key, $default);
        } catch (BindingResolutionException) {
            return $default;
        }
    }

    private function normalizeEntryName(string $entryName): string
    {
        $entryName = str_replace('\\', '/', trim($entryName));
        $entryName = ltrim($entryName, '/');

        while (str_starts_with($entryName, './')) {
            $entryName = substr($entryName, 2);
        }

        if ($entryName === '' || str_contains($entryName, "\0")) {
            return '';
        }

        return preg_replace('#/+#', '/', $entryName) ?? '';
    }
}
