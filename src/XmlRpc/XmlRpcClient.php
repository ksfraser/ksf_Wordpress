<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\XmlRpc;

interface XmlRpcClient
{
    /**
     * @param mixed ...$params
     */
    public function query(string $method, ...$params): bool;

    /**
     * @return mixed
     */
    public function getResponse();

    public function getErrorCode(): int;

    public function getErrorMessage(): string;
}
