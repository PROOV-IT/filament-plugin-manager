<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Support;

final class PluginManifest
{
    /**
     * @param  array{
     *     name: string,
     *     slug: string,
     *     version: string,
     *     namespace: string,
     *     entry: string,
     *     requires: array<string, string>,
     *     provider?: class-string|null,
     *     depends?: array<string, string>,
     *     optional?: array<string, string>,
     *     conflicts?: array<string, string>,
     *     provides?: array<int, string>,
     *     hooks?: array<int, string>,
     *     events?: array<int, string>,
     *     capabilities?: array<int, string>,
     *     permissions?: array<int, string>,
     *     settings?: array<int, string>,
     *     checksum?: string|null,
     *     signature?: string|null,
     *     schema_version?: string|null
     * } $data
     */
    private function __construct(private array $data) {}

    /**
     * @param  array{
     *     name: string,
     *     slug: string,
     *     version: string,
     *     namespace: string,
     *     entry: string,
     *     requires: array<string, string>,
     *     provider?: class-string|null,
     *     depends?: array<string, string>,
     *     optional?: array<string, string>,
     *     conflicts?: array<string, string>,
     *     provides?: array<int, string>,
     *     hooks?: array<int, string>,
     *     events?: array<int, string>,
     *     capabilities?: array<int, string>,
     *     permissions?: array<int, string>,
     *     settings?: array<int, string>,
     *     checksum?: string|null,
     *     signature?: string|null,
     *     schema_version?: string|null
     * } $data
     */
    public static function fromArray(array $data): self
    {
        return new self($data);
    }

    /**
     * @return array{
     *     name: string,
     *     slug: string,
     *     version: string,
     *     namespace: string,
     *     entry: string,
     *     requires: array<string, string>,
     *     provider?: class-string|null,
     *     depends?: array<string, string>,
     *     optional?: array<string, string>,
     *     conflicts?: array<string, string>,
     *     provides?: array<int, string>,
     *     hooks?: array<int, string>,
     *     events?: array<int, string>,
     *     capabilities?: array<int, string>,
     *     permissions?: array<int, string>,
     *     settings?: array<int, string>,
     *     checksum?: string|null,
     *     signature?: string|null,
     *     schema_version?: string|null
     * }
     */
    public function toArray(): array
    {
        return $this->data;
    }

    public function name(): string
    {
        return $this->data['name'];
    }

    public function slug(): string
    {
        return $this->data['slug'];
    }

    public function version(): string
    {
        return $this->data['version'];
    }

    public function namespace(): string
    {
        return $this->data['namespace'];
    }

    public function entry(): string
    {
        return $this->data['entry'];
    }

    /**
     * @return array<string, string>
     */
    public function requires(): array
    {
        return $this->data['requires'];
    }
}
