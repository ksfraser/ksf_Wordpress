<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\Tests\Unit\Admin;

use ksfraser\MockWordPress\TestCase;
use ksfraser\Wordpress\Admin\AdminNotice;
use ksfraser\Wordpress\Admin\AdminNoticeRenderer;

final class AdminNoticeRendererTest extends TestCase
{
    public function testRendersNoticeHtml(): void
    {
        $renderer = new AdminNoticeRenderer();
        $html = $renderer->render(new AdminNotice('s', 'error', '<strong>Bad</strong>'));
        $this->assertSame('<div class="error"><p><strong>Bad</strong></p></div>', $html);
    }
}
