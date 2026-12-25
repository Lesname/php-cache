<?php

declare(strict_types=1);

namespace LesCache\Serializer;

use Override;
use NoDiscard;

final class NativeSerializer implements Serializer
{
    #[Override]
    #[NoDiscard]
    public function serialize(mixed $value): string
    {
        return serialize($value);
    }

    #[Override]
    #[NoDiscard]
    public function unserialize(string $value): mixed
    {
        return unserialize($value);
    }
}
