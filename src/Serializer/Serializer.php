<?php

declare(strict_types=1);

namespace LesCache\Serializer;

interface Serializer
{
    public function serialize(mixed $value): string;

    public function unserialize(string $value): mixed;
}
