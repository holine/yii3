<?php

declare(strict_types=1);

namespace Common\Middlewares;

use HttpSoft\Message\ResponseTrait;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;
use Throwable;

final class Response implements ResponseInterface
{
    use ResponseTrait;

    private ?Throwable $exception = null;

    private mixed $data = null;

    /**
     * @param int $statusCode
     * @param array $headers
     * @param StreamInterface|string|resource|null $body
     * @param string $protocol
     * @param string $reasonPhrase
     */
    public function __construct(
        int $statusCode = 200,
        array $headers = [],
        $body = null,
        string $protocol = '1.1',
        string $reasonPhrase = '',
    ) {
        $this->init($statusCode, $reasonPhrase, $headers, $body, $protocol);
    }

    public function withException(Throwable $exception): self
    {
        $new = clone $this;
        $new->exception = $exception;
        return $new;
    }

    public function getException(): ?Throwable
    {
        return $this->exception;
    }

    public function hasException(): bool
    {
        return $this->exception !== null;
    }

    public function withData(mixed $data): self
    {
        $new = clone $this;
        $new->data = $data;
        return $new;
    }

    public function getData(): mixed
    {
        return $this->data;
    }
}
