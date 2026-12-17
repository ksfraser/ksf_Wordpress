<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\XmlRpc;

/**
 * Test/dev transport.
 */
final class ArrayXmlRpcClient implements XmlRpcClient
{
    /** @var array<int, array{method:string,params:array,response:mixed,ok:bool,code:int,message:string}> */
    public $calls = array();
    /** @var mixed */
    private $response;
    /** @var bool */
    private $ok;
    /** @var int */
    private $code;
    /** @var string */
    private $message;

    /**
     * @param mixed $response
     */
    public function __construct($response = null, bool $ok = true, int $code = 0, string $message = '')
    {
        $this->response = $response;
        $this->ok = $ok;
        $this->code = $code;
        $this->message = $message;
    }

    public function queue($response, bool $ok = true, int $code = 0, string $message = ''): void
    {
        $this->response = $response;
        $this->ok = $ok;
        $this->code = $code;
        $this->message = $message;
    }

    public function query(string $method, ...$params): bool
    {
        $this->calls[] = array(
            'method' => $method,
            'params' => $params,
            'response' => $this->response,
            'ok' => $this->ok,
            'code' => $this->code,
            'message' => $this->message,
        );

        return $this->ok;
    }

    public function getResponse()
    {
        return $this->response;
    }

    public function getErrorCode(): int
    {
        return $this->code;
    }

    public function getErrorMessage(): string
    {
        return $this->message;
    }
}
