<?php

declare(strict_types=1);

namespace LesCache\Redis;

use Redis;
use NoDiscard;
use Psr\Clock\ClockInterface;
use LesCache\Serializer\Serializer;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Psr\Container\ContainerExceptionInterface;

final class ExtCacheFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    #[NoDiscard]
    public function __invoke(ContainerInterface $container): ExtCache
    {
        $serializer = $container->get(Serializer::class);
        assert($serializer instanceof Serializer);

        $clock = $container->get(ClockInterface::class);
        assert($clock instanceof ClockInterface);

        $redis = $container->get(Redis::class);
        assert($redis instanceof Redis);

        return new ExtCache($serializer, $clock, $redis);
    }
}
