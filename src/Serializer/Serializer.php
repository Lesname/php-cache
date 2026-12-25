<?php

declare(strict_types=1);

namespace LesCache\Serializer;

use NoDiscard;

interface Serializer
{
    #[NoDiscard]
    public function serialize(mixed $value): string;

    #[NoDiscard]
    public function unserialize(string $value): mixed;
}
