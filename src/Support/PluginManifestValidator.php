<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Support;

use InvalidArgumentException;
use Proovit\FilamentPluginManager\Contracts\PluginContract;

final class PluginManifestValidator
{
    /**
     * @param  array<string, mixed>  $manifest
     */
    public function validate(array $manifest, bool $requireEntryClassExists = true): PluginManifest
    {
        foreach (['name', 'slug', 'version', 'namespace', 'entry', 'requires'] as $key) {
            if (! array_key_exists($key, $manifest) || $manifest[$key] === '' || $manifest[$key] === []) {
                throw new InvalidArgumentException("Manifest field [{$key}] is required.");
            }
        }

        if (! is_string($manifest['slug']) || ! preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $manifest['slug'])) {
            throw new InvalidArgumentException('Manifest slug must be kebab-case.');
        }

        if (! is_string($manifest['version']) || ! preg_match('/^\d+\.\d+\.\d+(?:\.\d+)?$/', $manifest['version'])) {
            throw new InvalidArgumentException('Manifest version must be semver with an optional hotfix segment.');
        }

        if (! is_string($manifest['namespace']) || ! preg_match('/^(?:[A-Z][A-Za-z0-9_]*\\\\)+$/', trim($manifest['namespace'], '\\').'\\')) {
            throw new InvalidArgumentException('Manifest namespace must be a valid PSR-4 namespace.');
        }

        if (! is_string($manifest['entry'])) {
            throw new InvalidArgumentException('Manifest entry class must be a string.');
        }

        if ($requireEntryClassExists) {
            if (! class_exists($manifest['entry'])) {
                throw new InvalidArgumentException('Manifest entry class must exist after autoload.');
            }

            if (! is_subclass_of($manifest['entry'], PluginContract::class)) {
                throw new InvalidArgumentException('Manifest entry class must implement '.PluginContract::class.'.');
            }
        }

        $validated = [
            'name' => $manifest['name'],
            'slug' => $manifest['slug'],
            'version' => $manifest['version'],
            'namespace' => $manifest['namespace'],
            'entry' => $manifest['entry'],
            'requires' => $this->normalizeConstraints($manifest['requires'], 'requires'),
        ];

        foreach (['provider', 'checksum', 'signature', 'schema_version'] as $key) {
            if (array_key_exists($key, $manifest)) {
                $validated[$key] = $manifest[$key];
            }
        }

        foreach (['depends', 'optional', 'conflicts'] as $key) {
            if (isset($manifest[$key])) {
                if (! is_array($manifest[$key])) {
                    throw new InvalidArgumentException("Manifest field [{$key}] must be an array.");
                }

                $validated[$key] = $this->normalizeConstraints($manifest[$key], $key);
            }
        }

        foreach (['provides', 'hooks', 'events', 'capabilities', 'permissions', 'settings'] as $key) {
            if (isset($manifest[$key])) {
                if (! is_array($manifest[$key])) {
                    throw new InvalidArgumentException("Manifest field [{$key}] must be an array.");
                }

                $validated[$key] = array_values(array_map(static fn (mixed $value): string => (string) $value, $manifest[$key]));
            }
        }

        return PluginManifest::fromArray($validated);
    }

    /**
     * @param  array<string, mixed>  $constraints
     * @return array<string, string>
     */
    private function normalizeConstraints(array $constraints, string $field): array
    {
        $normalized = [];

        foreach ($constraints as $package => $constraint) {
            $normalized[$package] = $this->normalizeConstraintValue($constraint, $field, $package);
        }

        return $normalized;
    }

    private function normalizeConstraintValue(mixed $constraint, string $field, string $package): string
    {
        if ($package === '' || ! is_string($constraint) || $constraint === '') {
            throw new InvalidArgumentException("Manifest field [{$field}] must contain valid package constraints.");
        }

        return $constraint;
    }
}
