<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\Tests\Unit\Admin;

use ksfraser\MockWordPress\TestCase;
use ksfraser\Wordpress\Admin\AdminNotice;
use ksfraser\Wordpress\Admin\AdminNoticeStore;

final class AdminNoticeStoreTest extends TestCase
{
    public function testStoresAndClearsNotices(): void
    {
        $store = new AdminNoticeStore();
        $store->add(new AdminNotice('a', 'error', 'm'));
        $store->add(new AdminNotice('a', 'updated', 'm2'));

        $all = $store->all();
        $this->assertCount(1, $all);
        $this->assertSame('updated', $all['a']->cssClass());

        $store->clear();
        $this->assertSame(array(), $store->all());
    }
}
