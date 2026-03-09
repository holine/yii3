<?php

declare(strict_types=1);

namespace Common\Middlewares;

use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Throwable;
use Yiisoft\ErrorHandler\Middleware\ExceptionResponder;
use Yiisoft\Injector\Injector;

final readonly class ExceptionResponderFactory
{
    public function __construct(
        private ResponseFactoryInterface $responseFactory,
        private Response $response,
        private Injector $injector,
    ) {}

    public function create(): ExceptionResponder
    {
        return new ExceptionResponder(
            [
                Throwable::class => $this->throwable(...),
            ],
            $this->responseFactory,
            $this->injector,
        );
    }

    private function throwable(Throwable $exception): ResponseInterface
    {
        return $this->response->withException($exception);
    }
}
