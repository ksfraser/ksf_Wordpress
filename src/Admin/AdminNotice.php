<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\Admin;

final class AdminNotice
{
    /** @var string */
    private $slug;
    /** @var string */
    private $class;
    /** @var string */
    private $message;

    public function __construct(string $slug, string $class, string $message)
    {
        if ($slug === '' || $class === '' || $message === '') {
            throw new \InvalidArgumentException('Notice fields cannot be empty');
        }
        $this->slug = $slug;
        $this->class = $class;
        $this->message = $message;
    }

    public function slug(): string
    {
        return $this->slug;
    }

    public function cssClass(): string
    {
        return $this->class;
    }

    public function message(): string
    {
        return $this->message;
    }
}
