<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\Tests\Unit\Admin;

use ksfraser\MockWordPress\TestCase;
use ksfraser\Wordpress\Admin\AdminNotice;

final class AdminNoticeTest extends TestCase
{
    public function testStoresNoticeFields(): void
    {
        $notice = new AdminNotice('update_wc', 'error', 'Update WooCommerce');
        $this->assertSame('update_wc', $notice->slug());
        $this->assertSame('error', $notice->cssClass());
        $this->assertSame('Update WooCommerce', $notice->message());
    }

    public function testRejectsEmptyFields(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new AdminNotice('', 'error', 'x');
    }
}
