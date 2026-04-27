# Roadmap

This file tracks the implementation order for `proovit/filament-plugin-manager`.
Statuses used here are intentionally simple:

- `backlog`
- `in_progress`
- `blocked`
- `done`

## Phase 1: Foundation

- [done] Package scaffold, Composer metadata, and baseline QA
- [done] Filament plugin entry point and service provider
- [done] Strict plugin manifest object and validator
- [done] Registry and update-log storage models
- [done] Package docs, tests, Pint, PHPStan, and Pest

## Phase 2: Secure Uploads

- [done] ZIP upload endpoint and admin action
- [done] Archive size, MIME, extension, and path traversal validation
- [in_progress] Manifest checksum and optional signature verification
- [done] Temporary extraction sandbox and cleanup flow

## Phase 3: Installation Lifecycle

- [backlog] Plugin discovery and compatibility checks
- [backlog] Install service and status transitions
- [backlog] Enable/disable actions
- [backlog] Plugin migration tracking
- [backlog] Plugin update log persistence

## Phase 4: Rollback

- [backlog] Version comparison and downgrade rejection rules
- [backlog] Release path swapping
- [backlog] Rollback manager and rollback-required status
- [backlog] Failed update recovery flow

## Phase 5: Developer Experience

- [backlog] Artisan generator commands
- [backlog] Plugin packaging command
- [backlog] Plugin validator command
- [backlog] Authoring guide and upgrade guide

## Phase 6: Filament Admin UI

- [backlog] Plugin list resource enhancements
- [backlog] Plugin upload page
- [backlog] Plugin details page
- [backlog] Update log page
- [backlog] Settings page for runtime rules

## Phase 7: Hardening

- [backlog] Permission boundaries for upload, enable, disable, and delete
- [backlog] Plugin dependency resolution
- [backlog] Security tests for invalid archives and unsafe paths
- [backlog] Rollback scenario tests
