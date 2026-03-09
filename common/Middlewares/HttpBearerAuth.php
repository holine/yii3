<?php

declare(strict_types=1);

namespace Common\Middlewares;

use Exception;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Yiisoft\Auth\IdentityWithTokenRepositoryInterface;

class HttpBearerAuth implements MiddlewareInterface
{
    public function __construct(
        private IdentityWithTokenRepositoryInterface $identity,
        private array $skip,
    ) {}

    public function process(
        ServerRequestInterface $request,
        RequestHandlerInterface $handler
    ): ResponseInterface {
        if (in_array($request->getUri()->getPath(), $this->skip, true)) {
            return $handler->handle($request);
        }

        $header = $request->getHeaderLine('Authorization');

        if (!preg_match('/^Bearer\s+(.*?)$/', $header, $matches)) {
            return $this->unauthorized();
        }

        $token = $matches[1];

        $identity = $this->identity->findIdentityByToken($token);

        if ($identity === null) {
            return $this->unauthorized();
        }

        $request = $request->withAttribute('identity', $identity);

        return $handler->handle($request);
    }

    private function unauthorized(): ResponseInterface
    {
        throw new Exception('Unauthorized', 401);
    }
}
