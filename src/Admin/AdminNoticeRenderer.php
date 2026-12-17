<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\Admin;

final class AdminNoticeRenderer
{
    public function render(AdminNotice $notice): string
    {
        $class = htmlspecialchars($notice->cssClass(), ENT_QUOTES, 'UTF-8');
        $message = $notice->message();

        return '<div class="' . $class . '"><p>' . $message . '</p></div>';
    }
}
