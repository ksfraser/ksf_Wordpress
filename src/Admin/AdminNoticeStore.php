<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\Admin;

final class AdminNoticeStore
{
    /** @var array<string, AdminNotice> */
    private $notices = array();

    public function add(AdminNotice $notice): void
    {
        $this->notices[$notice->slug()] = $notice;
    }

    /**
     * @return array<string, AdminNotice>
     */
    public function all(): array
    {
        return $this->notices;
    }

    public function clear(): void
    {
        $this->notices = array();
    }
}
