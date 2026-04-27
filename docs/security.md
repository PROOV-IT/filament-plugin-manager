# Security

This scaffold assumes the final installer will enforce:

- zip archive size limits
- path traversal checks
- forbidden file and extension checks
- manifest validation before activation
- downgrade rejection by default
- checksum validation when a manifest checksum is present
- signature presence checks when configured
- temporary extraction sandboxes with cleanup

Unsigned plugins are rejected by default through configuration.
