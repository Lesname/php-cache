<?php

declare(strict_types=1);

namespace LesCache;

use Override;
use NoDiscard;
use DateInterval;

/**
 * Cache that does nothing
 */
final class VoidCache extends AbstractCache
{
    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public function get(string $key, mixed $default = null): mixed
    {
        return $default;
    }

    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public function set(string $key, mixed $value, null|int|DateInterval $ttl = null): bool
    {
        return true;
    }

    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public function delete(string $key): bool
    {
        return true;
    }

    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public function clear(): bool
    {
        return true;
    }

    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public function has(string $key): bool
    {
        return false;
    }
}
