<?php

declare(strict_types=1);

return [
    'plugins_path' => base_path('plugins'),
    'temporary_path' => storage_path('app/filament-plugin-manager'),
    'max_upload_size_kb' => 51200,
    'allow_unsigned_plugins' => false,
    'allow_downgrade' => false,
    'allow_reinstall_same_version' => false,
    'uploads' => [
        'allowed_mime_types' => [
            'application/zip',
            'application/x-zip-compressed',
            'application/octet-stream',
        ],
        'forbidden_files' => [
            '.env',
            '.env.example',
            'composer.lock',
        ],
        'forbidden_extensions' => [
            'phar',
            'exe',
            'sh',
            'bat',
            'cmd',
        ],
        'require_signature' => true,
    ],
];
