<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\Tests\Unit\Plugin;

use ksfraser\MockWordPress\TestCase;
use ksfraser\Wordpress\Plugin\EnvironmentChecker;

final class EnvironmentCheckerTest extends TestCase
{
    public function testChecksPhpAndWordPressVersions(): void
    {
        $checker = new EnvironmentChecker();
        $this->assertTrue($checker->isPhpCompatible(PHP_VERSION, '7.3'));
        $this->assertFalse($checker->isPhpCompatible('7.2.0', '7.3'));
        $this->assertTrue($checker->isWordPressCompatible('6.5', '4.6'));
        $this->assertTrue($checker->isWordPressCompatible('6.5', ''));
    }
}
