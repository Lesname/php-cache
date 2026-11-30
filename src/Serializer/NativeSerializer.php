<?php

declare(strict_types=1);

namespace LesCache\Serializer;

use Override;

final class NativeSerializer implements Serializer
{
    #[Override]
    public function serialize(mixed $value): string
    {
        return serialize($value);
    }

    #[Override]
    public function unserialize(string $value): mixed
    {
        return unserialize($value);
    }
}
