# Configuration

The package ships with `config/filament-plugin-manager.php`.

## Options

- `plugins_path`: where uploaded plugins are stored
- `temporary_path`: scratch directory for validation and extraction
- `max_upload_size_kb`: maximum plugin archive size
- `allow_unsigned_plugins`: allow unsigned plugin archives
- `allow_downgrade`: allow version downgrades
- `allow_reinstall_same_version`: allow reinstalling the same version

The upload validator also reads `uploads.allowed_mime_types`, `uploads.forbidden_files`, `uploads.forbidden_extensions`, and `uploads.require_signature`.
