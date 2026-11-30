<?php

declare(strict_types=1);

namespace LesCache\Config;

use Redis;
use Predis\Client;
use LesCache\VoidCache;
use LesCache\ArrayCache;
use LesCache\RequestCache;
use LesCache\NullableCache;
use Predis\ClientInterface;
use LesCache\Redis\ExtCache;
use LesCache\Redis\RedisCache;
use LesCache\Redis\PredisCache;
use Psr\SimpleCache\CacheInterface;
use LesCache\Serializer\Serializer;
use LesCache\Redis\ExtRedisFactory;
use LesCache\Redis\ExtCacheFactory;
use LesCache\Redis\RedisCacheFactory;
use LesCache\Redis\PredisCacheFactory;
use LesCache\Redis\PredisClientFactory;
use LesCache\Serializer\NativeSerializer;

/**
 * @psalm-immutable
 */
final class ConfigProvider
{
    /**
     * @return array<string, mixed>
     *
     * @psalm-pure
     *
     * @psalm-suppress DeprecatedClass
     */
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'aliases' => [
                    CacheInterface::class => RedisCache::class,

                    Serializer::class => NativeSerializer::class,

                    ClientInterface::class => Client::class,
                ],
                'invokables' => [
                    // @phpstan-ignore-next-line
                    NullableCache::class => NullableCache::class,
                    VoidCache::class => VoidCache::class,
                    // @phpstan-ignore-next-line
                    RequestCache::class => RequestCache::class,
                    ArrayCache::class => ArrayCache::class,

                    NativeSerializer::class => NativeSerializer::class,
                ],
                'factories' => [
                    Client::class => PredisClientFactory::class,
                    PredisCache::class => PredisCacheFactory::class,

                    Redis::class => ExtRedisFactory::class,
                    ExtCache::class => ExtCacheFactory::class,
                    RedisCache::class => RedisCacheFactory::class,
                ],
            ],
        ];
    }
}
