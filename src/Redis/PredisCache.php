<?php

declare(strict_types=1);

namespace LesCache\Redis;

use Override;
use NoDiscard;
use DateInterval;
use LesCache\AbstractCache;
use Predis\ClientInterface;
use Psr\Clock\ClockInterface;
use LesCache\Serializer\Serializer;

final class PredisCache extends AbstractCache
{
    public function __construct(
        private readonly ClientInterface $client,
        private readonly Serializer $serializer,
        private readonly ClockInterface $clock,
    ) {}

    #[Override]
    #[NoDiscard]
    public function get(string $key, mixed $default = null): mixed
    {
        $value = $this->client->get($key);

        if (!is_string($value)) {
            return $default;
        }

        return $this->serializer->unserialize($value);
    }

    #[Override]
    #[NoDiscard]
    public function set(string $key, mixed $value, \DateInterval|int|null $ttl = null): bool
    {
        $serialized = $this->serializer->serialize($value);

        if (isset($ttl)) {
            if ($ttl instanceof DateInterval) {
                $now = $this->clock->now();
                $expires = $now->add($ttl);

                $ttl = $expires->getTimestamp() - $now->getTimestamp();
            }

            return (string)$this->client->setex($key, $ttl, $serialized) === 'OK';
        }

        $result = $this->client->set($key, $serialized);

        if ($result === null) {
            return true;
        }

        return (string)$result === 'OK';
    }

    #[Override]
    #[NoDiscard]
    public function delete(string $key): bool
    {
        $this->client->del($key);

        return true;
    }

    #[Override]
    #[NoDiscard]
    public function clear(): bool
    {
        $this->client->flushdb();

        return true;
    }

    #[Override]
    #[NoDiscard]
    public function has(string $key): bool
    {
        return $this->client->exists($key) === 1;
    }
}
