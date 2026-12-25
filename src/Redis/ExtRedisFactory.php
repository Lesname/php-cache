<?php

declare(strict_types=1);

namespace LesCache\Redis;

use Redis;
use NoDiscard;
use RuntimeException;
use Psr\Container\ContainerInterface;

final class ExtRedisFactory
{
    #[NoDiscard]
    public function __invoke(ContainerInterface $container): Redis
    {
        $config = $container->get('config');
        assert(is_array($config));
        assert(is_array($config[Redis::class]));

        $settings = $config[Redis::class];

        $redis = new Redis();
        $redis->connect(
            $this->getHost($settings),
            $this->getPort($settings),
            context: $this->getContext($settings)
        );

        if (isset($settings['keyPrefix'])) {
            assert(is_string($settings['keyPrefix']));

            $redis->setOption(Redis::OPT_PREFIX, $settings['keyPrefix']);
        }

        return $redis;
    }

    /**
     * @param array<mixed> $settings
     *
     * @psalm-pure
     */
    #[NoDiscard]
    private function getHost(array $settings): string
    {
        if (!isset($settings['host'])) {
            throw new RuntimeException('Host not set');
        }

        if (!is_string($settings['host'])) {
            throw new RuntimeException('Host must be string');
        }

        return $settings['host'];
    }

    /**
     * @param array<mixed> $settings
     *
     * @psalm-pure
     */
    #[NoDiscard]
    private function getPort(array $settings): int
    {
        if (isset($settings['port'])) {
            if (!is_int($settings['port'])) {
                throw new RuntimeException('Port must be int');
            }

            return $settings['port'];
        }

        return 6379;
    }

    /**
     * @param array<mixed> $settings
     *
     * @return array{auth: array{0: string | null, 1: string}}|null
     *
     * @psalm-pure
     */
    #[NoDiscard]
    private function getContext(array $settings): ?array
    {
        $context = [];

        if (isset($settings['password']) && is_string($settings['password'])) {
            $context['auth'] = isset($settings['username']) && is_string($settings['username'])
                ? [$settings['username'], $settings['password']]
                : [null, $settings['password']];
        }

        return $context !== []
            ? $context
            : null;
    }
}
