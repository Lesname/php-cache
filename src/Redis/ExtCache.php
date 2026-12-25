<?php

declare(strict_types=1);

namespace LesCache\Redis;

use Redis;
use Override;
use NoDiscard;
use DateInterval;
use LesCache\AbstractCache;
use Psr\Clock\ClockInterface;
use LesCache\Serializer\Serializer;

final class ExtCache extends AbstractCache
{
    /**
     * @psalm-mutation-free
     */
    public function __construct(
        private readonly Serializer $serializer,
        private readonly ClockInterface $clock,
        private readonly Redis $redis,
    ) {}

    #[NoDiscard]
    #[Override]
    public function get(string $key, mixed $default = null): mixed
    {
        $value = $this->redis->get($key);

        if (!is_string($value)) {
            return $default;
        }

        return $this->serializer->unserialize($value);
    }

    #[NoDiscard]
    #[Override]
    public function set(string $key, mixed $value, DateInterval|int|null $ttl = null): bool
    {
        $serialized = $this->serializer->serialize($value);

        if (isset($ttl)) {
            if ($ttl instanceof DateInterval) {
                $now = $this->clock->now();
                $expires = $now->add($ttl);

                $ttl = $expires->getTimestamp() - $now->getTimestamp();
            }

            return $this->redis->setEx($key, $ttl, $serialized) === true;
        }

        return $this->redis->set($key, $serialized) === true;
    }

    #[NoDiscard]
    #[Override]
    public function delete(string $key): bool
    {
        $this->redis->del($key);

        return true;
    }

    #[NoDiscard]
    #[Override]
    public function clear(): bool
    {
        $result = $this->redis->flushDB();

        return $result === true;
    }

    #[NoDiscard]
    #[Override]
    public function has(string $key): bool
    {
        return $this->redis->exists($key) === 1;
    }
}
