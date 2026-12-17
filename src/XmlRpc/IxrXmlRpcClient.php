<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\XmlRpc;

final class IxrXmlRpcClient implements XmlRpcClient
{
    /** @var \IXR_Client */
    private $client;

    public function __construct(string $endpoint)
    {
        if (!class_exists('\\IXR_Client')) {
            throw new \RuntimeException('IXR_Client is not available');
        }
        $this->client = new \IXR_Client($endpoint);
    }

    public function query(string $method, ...$params): bool
    {
        return (bool) $this->client->query($method, ...$params);
    }

    public function getResponse()
    {
        return $this->client->getResponse();
    }

    public function getErrorCode(): int
    {
        return (int) $this->client->getErrorCode();
    }

    public function getErrorMessage(): string
    {
        return (string) $this->client->getErrorMessage();
    }
}
