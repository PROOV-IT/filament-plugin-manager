<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Support;

use Illuminate\Http\UploadedFile;
use Proovit\FilamentPluginManager\Support\Archives\PluginArchiveExtractor;
use Proovit\FilamentPluginManager\Support\Archives\PluginArchiveValidator;
use Proovit\FilamentPluginManager\Support\Archives\PluginUploadResult;

final class PluginUploadService
{
    public function __construct(
        private readonly PluginArchiveValidator $validator,
        private readonly PluginArchiveExtractor $extractor,
        private readonly PluginInstaller $installer,
    ) {}

    public function upload(UploadedFile $archive): PluginUploadResult
    {
        $inspection = $this->validator->inspect($archive);
        $this->extractor->extract($inspection);
        
        $this->installer->install($inspection);

        return new PluginUploadResult($inspection);
    }
}
