<?php

declare(strict_types=1);

namespace LesCache\Redis;

use NoDiscard;
use Predis\Client;
use Psr\Container\ContainerInterface;

final class PredisClientFactory
{
    public function __invoke(ContainerInterface $container): Client
    {
        $config = $container->get('config');
        assert(is_array($config));
        assert(is_array($config[Client::class]));

        return new Client(
            $this->getParameters($config[Client::class]),
            $this->getOptions($config[Client::class]),
        );
    }

    /**
     * @param array<mixed> $settings
     *
     * @return array<mixed>
     */
    #[NoDiscard]
    private function getParameters(array $settings): array
    {
        assert(is_array($settings['parameters']));

        return $settings['parameters'];
    }

    /**
     * @param array<mixed> $settings
     *
     * @return array<mixed>|null
     */
    #[NoDiscard]
    private function getOptions(array $settings): ?array
    {
        if (isset($settings['options'])) {
            assert(is_array($settings['options']));

            return $settings['options'];
        }

        return null;
    }
}
