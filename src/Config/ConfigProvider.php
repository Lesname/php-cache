<?php

declare(strict_types=1);

namespace LesCache\Config;

use LesCache\VoidCache;
use LesCache\ArrayCache;
use LesCache\RequestCache;
use LesCache\NullableCache;
use LesCache\Redis\RedisCache;
use Psr\SimpleCache\CacheInterface;
use LesCache\Serializer\Serializer;
use LesCache\Redis\RedisCacheFactory;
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
                    RedisCache::class => RedisCacheFactory::class,
                ],
            ],
        ];
    }
}
