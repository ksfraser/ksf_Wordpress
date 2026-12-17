<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\Tests\Unit\XmlRpc;

use ksfraser\MockWordPress\TestCase;
use ksfraser\Wordpress\XmlRpc\IxrValueAdapter;

final class IxrValueAdapterTest extends TestCase
{
    public function testPassesThroughWhenIxrMissing(): void
    {
        $this->assertSame('hello', IxrValueAdapter::fromNative('hello'));
    }
}
