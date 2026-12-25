<?php

declare(strict_types=1);

namespace LesCache\Redis;

use NoDiscard;
use Predis\ClientInterface;
use Psr\Clock\ClockInterface;
use LesCache\Serializer\Serializer;
use Psr\Container\ContainerInterface;

final class PredisCacheFactory
{
    #[NoDiscard]
    public function __invoke(ContainerInterface $container): PredisCache
    {
        $client = $container->get(ClientInterface::class);
        assert($client instanceof ClientInterface);

        $serializer = $container->get(Serializer::class);
        assert($serializer instanceof Serializer);

        $clock = $container->get(ClockInterface::class);
        assert($clock instanceof ClockInterface);

        return new PredisCache($client, $serializer, $clock);
    }
}
