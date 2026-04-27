<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Support;

final class HookManager
{
    /** @var array<string, array<int, callable>> */
    private array $actions = [];

    /** @var array<string, array<int, callable>> */
    private array $filters = [];

    public function action(string $hook, callable $callback, int $priority = 10): void
    {
        $this->actions[$hook][$priority][] = $callback;
    }

    public function do(string $hook, mixed ...$args): void
    {
        foreach (($this->actions[$hook] ?? []) as $priority => $callbacks) {
            ksort($this->actions[$hook]);
            foreach ($callbacks as $callback) {
                $callback(...$args);
            }
        }
    }

    public function filter(string $hook, callable $callback, int $priority = 10): void
    {
        $this->filters[$hook][$priority][] = $callback;
    }

    public function apply(string $hook, mixed $value, mixed ...$args): mixed
    {
        if (!isset($this->filters[$hook])) {
            return $value;
        }

        ksort($this->filters[$hook]);
        foreach ($this->filters[$hook] as $callbacks) {
            foreach ($callbacks as $callback) {
                $value = $callback($value, ...$args);
            }
        }

        return $value;
    }
}
