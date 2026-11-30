<?php

declare(strict_types=1);

namespace LesCacheTest\Serializer;

use LesCache\Serializer\NativeSerializer;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(NativeSerializer::class)]
class NativeSerializerTest extends TestCase
{
    public function testSerialize(): void
    {
        $serializer = new NativeSerializer();

        $val = ['foo' => 'bar'];

        $serialized = $serializer->serialize($val);
        $unserialized = $serializer->unserialize($serialized);

        self::assertSame($val, $unserialized);
    }
}
