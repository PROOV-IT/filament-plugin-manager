<?php

declare(strict_types=1);

return [
    'navigation' => [
        'group' => 'Plugin Manager',
    ],
    'resources' => [
        'plugin' => [
            'singular' => 'Plugin',
            'plural' => 'Plugins',
        ],
        'update_log' => [
            'singular' => 'Update log',
            'plural' => 'Update logs',
        ],
    ],
    'columns' => [
        'name' => 'Name',
        'slug' => 'Slug',
        'version' => 'Version',
        'status' => 'Status',
        'namespace' => 'Namespace',
        'entry_class' => 'Entry class',
        'current_path' => 'Current path',
        'from_version' => 'From version',
        'to_version' => 'To version',
        'updated_at' => 'Updated at',
        'created_at' => 'Created at',
    ],
    'actions' => [
        'upload' => 'Upload',
        'enable' => 'Enable',
        'disable' => 'Disable',
        'view' => 'View',
    ],
    'upload' => [
        'title' => 'Upload plugin archive',
        'navigation' => 'Upload plugin',
        'section' => [
            'heading' => 'Archive',
            'body' => 'Upload a ZIP file that contains a strict plugin manifest at the archive root.',
        ],
        'note' => [
            'heading' => 'Security notes',
            'body' => 'The archive is validated before extraction. Path traversal, forbidden files, and forbidden extensions are rejected.',
        ],
        'fields' => [
            'archive' => 'Plugin archive',
        ],
        'actions' => [
            'upload' => 'Validate archive',
        ],
        'notifications' => [
            'success_title' => 'Plugin archive validated',
            'success_body' => 'The archive for :slug (:version) has been staged successfully.',
            'failed_title' => 'Plugin archive rejected',
            'invalid_archive' => 'Please choose a ZIP archive before submitting the form.',
        ],
    ],
    'statuses' => [
        'uploaded' => 'Uploaded',
        'validated' => 'Validated',
        'installed' => 'Installed',
        'enabled' => 'Enabled',
        'disabled' => 'Disabled',
        'upgrading' => 'Upgrading',
        'failed' => 'Failed',
        'rollback_required' => 'Rollback required',
        'removed' => 'Removed',
    ],
];
