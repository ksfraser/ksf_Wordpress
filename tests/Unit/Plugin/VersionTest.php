<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\Tests\Unit\Plugin;

use ksfraser\MockWordPress\TestCase;
use ksfraser\Wordpress\Plugin\Version;

final class VersionTest extends TestCase
{
    public function testMinimumVersionComparison(): void
    {
        $version = new Version();
        $this->assertTrue($version->atLeast('7.3.0', '7.3'));
        $this->assertTrue($version->atLeast('8.1.2', '7.3'));
        $this->assertFalse($version->atLeast('7.2.9', '7.3'));
        $this->assertTrue($version->atLeast('6.0', ''));
    }
}
